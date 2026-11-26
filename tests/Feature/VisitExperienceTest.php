<?php

namespace Tests\Feature;

use App\Models\Alert;
use App\Models\Device;
use App\Models\Enclosure;
use App\Models\RouteNode;
use App\Models\RouteSegment;
use App\Models\SensorReading;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VisitExperienceTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitors_can_open_the_animal_directory(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/animals');

        $response->assertOk();
        $response->assertSee('Tiger');
        $response->assertSee('Peacock');
    }

    public function test_staff_can_sign_in_to_the_dashboard(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->post('/staff/login', [
            'email' => 'admin@albaypark.test',
            'password' => 'ChangeMe!2026',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_staff_dashboard_includes_logout_confirmation_interface(): void
    {
        $this->seed(DatabaseSeeder::class);
        $administrator = User::query()->where('email', 'admin@albaypark.test')->firstOrFail();

        $this->actingAs($administrator)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Are you sure you want to log out?')
            ->assertSee('Yes, log out');
    }

    public function test_administrator_can_assign_a_device_to_an_enclosure(): void
    {
        $this->seed(DatabaseSeeder::class);
        $administrator = User::query()->where('email', 'admin@albaypark.test')->firstOrFail();
        $enclosure = Enclosure::query()->firstOrFail();
        $device = Device::query()->where('enclosure_id', '!=', $enclosure->id)->firstOrFail();

        $response = $this->actingAs($administrator)
            ->from('/admin')
            ->put(route('admin.enclosures.device.update', $enclosure), ['device_id' => $device->id]);

        $response->assertRedirect('/admin');
        $this->assertDatabaseHas('devices', ['id' => $device->id, 'enclosure_id' => $enclosure->id]);
    }

    public function test_administrator_can_create_a_pinned_enclosure(): void
    {
        $this->seed(DatabaseSeeder::class);
        $administrator = User::query()->where('email', 'admin@albaypark.test')->firstOrFail();

        $response = $this->actingAs($administrator)->post(route('admin.enclosures.store'), [
            'name' => 'Butterfly Garden',
            'description' => 'A new pollinator habitat.',
            'latitude' => 13.157200,
            'longitude' => 123.730400,
            'status' => 'open',
        ]);

        $response->assertRedirect(route('admin.enclosures.index'));
        $this->assertDatabaseHas('enclosures', ['name' => 'Butterfly Garden', 'latitude' => 13.157200]);
    }

    public function test_administrator_can_add_an_animal_profile_and_run_the_simulator(): void
    {
        $this->seed(DatabaseSeeder::class);
        $administrator = User::query()->where('email', 'admin@albaypark.test')->firstOrFail();
        $enclosure = Enclosure::query()->firstOrFail();

        $this->actingAs($administrator)->post(route('admin.animals.store'), [
            'enclosure_id' => $enclosure->id,
            'common_name' => 'Butterfly',
            'scientific_name' => 'Papilio demoleus',
            'description' => 'A colourful garden butterfly.',
            'cover_emoji' => '🦋',
            'is_published' => true,
        ])->assertRedirect(route('admin.animals.index'));

        $readingCount = SensorReading::query()->count();
        $this->actingAs($administrator)->post(route('admin.simulations.store'))->assertRedirect();

        $this->assertGreaterThan($readingCount, SensorReading::query()->count());
        $this->actingAs($administrator)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Device assignments')
            ->assertSee('Live conditions map')
            ->assertSee('IoT conditions by enclosure');
    }

    public function test_administrator_can_trigger_and_view_a_test_alert(): void
    {
        $this->seed(DatabaseSeeder::class);
        $administrator = User::query()->where('email', 'admin@albaypark.test')->firstOrFail();

        $this->actingAs($administrator)
            ->post(route('admin.test-anomaly.store'))
            ->assertRedirect();

        $this->assertDatabaseCount('alerts', 1);
        $this->assertSame('critical', Alert::query()->firstOrFail()->severity);
        $this->actingAs($administrator)->get(route('admin.dashboard'))->assertOk()->assertSee('Active alerts');
    }

    public function test_animal_map_uses_walkway_route_guidance(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/map/tiger')
            ->assertOk()
            ->assertSee('Full screen')
            ->assertSee('map-shell')
            ->assertSee('Zoo Entrance')
            ->assertSee('Follow the marked connector');
    }

    public function test_administrator_can_draw_a_walkway_and_assign_an_enclosure_entrance(): void
    {
        $this->seed(DatabaseSeeder::class);
        $administrator = User::query()->where('email', 'admin@albaypark.test')->firstOrFail();
        $tigerEnclosure = Enclosure::query()->where('slug', 'tiger')->firstOrFail();

        $this->actingAs($administrator)
            ->get(route('admin.routes.index'))
            ->assertOk()
            ->assertSee('Route editor');

        $entrance = RouteNode::query()->create([
            'name' => 'Zoo Entrance',
            'type' => 'entrance',
            'latitude' => 13.156181,
            'longitude' => 123.730482,
        ]);
        $tigerGate = RouteNode::query()->create([
            'name' => 'Tiger viewing gate',
            'type' => 'enclosure_entrance',
            'latitude' => 13.158168,
            'longitude' => 123.730216,
        ]);

        $this->actingAs($administrator)->post(route('admin.routes.segments.store'), [
            'from_node_id' => $entrance->id,
            'to_node_id' => $tigerGate->id,
            'name' => 'Main visitor walkway',
            'geometry' => json_encode([
                [13.156181, 123.730482],
                [13.157490, 123.730650],
                [13.158168, 123.730216],
            ]),
            'is_bidirectional' => true,
        ])->assertRedirect();

        $this->assertDatabaseHas('route_segments', [
            'from_node_id' => $entrance->id,
            'to_node_id' => $tigerGate->id,
            'name' => 'Main visitor walkway',
        ]);

        $this->actingAs($administrator)
            ->put(route('admin.routes.enclosures.update', $tigerEnclosure), ['route_node_id' => $tigerGate->id])
            ->assertRedirect();

        $this->assertDatabaseHas('enclosures', [
            'id' => $tigerEnclosure->id,
            'route_node_id' => $tigerGate->id,
        ]);
        $this->assertSame(1, RouteSegment::query()->count());
        $this->get('/map/tiger')->assertOk()->assertSee('Main visitor walkway')->assertSee('Arrive at the Tiger visitor entrance.');
    }

    public function test_map_uses_current_park_location_as_the_route_start(): void
    {
        $this->seed(DatabaseSeeder::class);
        $rabbitEnclosure = Enclosure::query()->where('slug', 'rabbit')->firstOrFail();
        $entrance = RouteNode::query()->create(['name' => 'Zoo Entrance', 'type' => 'entrance', 'latitude' => 13.156181, 'longitude' => 123.730482]);
        $ticketing = RouteNode::query()->create(['name' => 'Ticketing Booth', 'type' => 'junction', 'latitude' => 13.156848, 'longitude' => 123.730423]);
        $southWalkway = RouteNode::query()->create(['name' => 'South walkway', 'type' => 'junction', 'latitude' => 13.157060, 'longitude' => 123.730470]);
        $rabbitGate = RouteNode::query()->create(['name' => 'Rabbit visitor gate', 'type' => 'enclosure_entrance', 'latitude' => 13.156483, 'longitude' => 123.730254]);

        RouteSegment::query()->create(['from_node_id' => $entrance->id, 'to_node_id' => $ticketing->id, 'name' => 'Entry path', 'is_bidirectional' => true]);
        RouteSegment::query()->create(['from_node_id' => $ticketing->id, 'to_node_id' => $southWalkway->id, 'name' => 'Ticketing path', 'is_bidirectional' => true]);
        RouteSegment::query()->create(['from_node_id' => $southWalkway->id, 'to_node_id' => $rabbitGate->id, 'name' => 'Rabbit path', 'is_bidirectional' => true]);
        $rabbitEnclosure->update(['route_node_id' => $rabbitGate->id]);

        $this->get('/map/rabbit?latitude=13.157060&longitude=123.730470')
            ->assertOk()
            ->assertSee('Start from your current location near South walkway.')
            ->assertSee('Follow Rabbit path to Rabbit visitor gate.')
            ->assertDontSee('Follow Ticketing path to South walkway.');
    }

    public function test_administrator_can_submit_custom_emulator_readings_and_staff_can_view_reports(): void
    {
        $this->seed(DatabaseSeeder::class);
        $administrator = User::query()->where('email', 'admin@albaypark.test')->firstOrFail();
        $device = Device::query()->firstOrFail();
        $readingCount = SensorReading::query()->count();

        $this->actingAs($administrator)->post(route('admin.emulator.store'), [
            'device_id' => $device->id,
            'temperature' => 31.5,
            'humidity' => 78.0,
            'water_level' => 80.0,
            'light' => 14000,
            'battery_pct' => 88,
        ])->assertRedirect();

        $this->assertSame($readingCount + 4, SensorReading::query()->count());
        $this->assertDatabaseHas('devices', ['id' => $device->id, 'battery_pct' => 88]);
        $this->actingAs($administrator)->get(route('admin.reports.index'))->assertOk()->assertSee('Environmental reports');
    }
}
