<?php

namespace Database\Seeders;

use App\Models\Animal;
use App\Models\Device;
use App\Models\Enclosure;
use App\Models\Poi;
use App\Models\SensorReading;
use App\Models\Species;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'admin@albaypark.test'],
            ['name' => 'Park Administrator', 'password' => Hash::make('AlbayPark-2026-Strong!'), 'role' => 'admin', 'is_active' => true],
        );

        $pois = [
            ['Zoo Entrance', 'entrance', 13.156181, 123.730482],
            ['Ticketing Booth', 'ticket', 13.156848, 123.730423],
            ['Main Office', 'office', 13.156306, 123.730221],
            ['Canteen', 'canteen', 13.157077, 123.730785],
            ['Comfort Rooms', 'toilet', 13.157682, 123.730888],
            ['Playground South', 'playground', 13.156785, 123.730214],
            ['Playground North', 'playground', 13.158209, 123.730767],
            ['Basketball Court', 'court', 13.157738, 123.730653],
            ['Parking', 'parking', 13.156634, 123.730512],
        ];

        foreach ($pois as [$name, $type, $latitude, $longitude]) {
            Poi::query()->firstOrCreate(['name' => $name], compact('type', 'latitude', 'longitude'));
        }

        if (Animal::query()->exists()) {
            return;
        }

        $animals = [
            ['Peacock', 'Pavo cristatus', '🦚', 13.157540, 123.730893, 'Least Concern', 'An elegant bird known for its spectacular fan of iridescent tail feathers.', 'Seeds, insects & fruit', 'Woodland & open country'],
            ['Turtle (Pabo)', 'Cuora amboinensis', '🐢', 13.157494, 123.730545, 'Endangered', 'A calm, semi-aquatic reptile that enjoys warm, shaded pools.', 'Plants, fruit & small invertebrates', 'Wetlands & forests'],
            ['Rabbit', 'Oryctolagus cuniculus', '🐇', 13.156483, 123.730254, 'Endangered', 'A gentle and social grazer with excellent hearing and quick reflexes.', 'Grasses & leafy greens', 'Grasslands'],
            ['Crocodile', 'Crocodylus porosus', '🐊', 13.157491, 123.730739, 'Least Concern', 'A powerful aquatic ambush predator and a vital part of coastal ecosystems.', 'Fish, birds & mammals', 'Rivers & estuaries'],
            ['Ostrich', 'Struthio camelus', '🪶', 13.157097, 123.731087, 'Least Concern', 'The world’s largest bird is also an impressive runner.', 'Plants, seeds & insects', 'Savanna'],
            ['Horses', 'Equus ferus caballus', '🐴', 13.157489, 123.731153, 'Domesticated', 'Curious, social animals with a close connection to people.', 'Grass & hay', 'Grassland'],
            ['Sheep', 'Ovis aries', '🐑', 13.158750, 123.730647, 'Domesticated', 'A peaceful grazer that lives best as part of a flock.', 'Grass & plants', 'Pasture'],
            ['Tiger', 'Panthera tigris', '🐅', 13.158168, 123.730216, 'Endangered', 'A solitary big cat with a uniquely striped coat.', 'Meat', 'Forest & grassland'],
            ['Monkey', 'Macaca fascicularis', '🐒', 13.157756, 123.730080, 'Vulnerable', 'A clever, social primate that uses hands to explore its world.', 'Fruit, seeds & insects', 'Tropical forest'],
            ['Reindeer', 'Rangifer tarandus', '🦌', 13.157223, 123.729696, 'Vulnerable', 'A herd animal famous for its remarkable antlers.', 'Lichen, grass & leaves', 'Tundra'],
            ['Chicken', 'Gallus gallus domesticus', '🐓', 13.157597, 123.729932, 'Domesticated', 'A bright and sociable bird often seen scratching for food.', 'Seeds & insects', 'Farmyard'],
        ];

        foreach ($animals as $index => [$name, $scientificName, $emoji, $latitude, $longitude, $status, $description, $diet, $habitat]) {
            $species = Species::query()->create(['common_name' => $name, 'scientific_name' => $scientificName, 'conservation_status' => $status, 'description' => $description, 'diet' => $diet, 'habitat' => $habitat, 'temp_min' => 24, 'temp_max' => 34, 'fun_facts' => ['Every species has its own special place in the park ecosystem.']]);
            $enclosure = Enclosure::query()->create(['name' => "{$name} Enclosure", 'slug' => str($name)->slug(), 'osm_way_id' => 1580033698 + $index, 'description' => "Home of the park's {$name}.", 'latitude' => $latitude, 'longitude' => $longitude]);
            Animal::query()->create(['enclosure_id' => $enclosure->id, 'species_id' => $species->id, 'slug' => str($name)->slug(), 'description' => $description, 'cover_emoji' => $emoji]);
            $device = Device::query()->create(['enclosure_id' => $enclosure->id, 'name' => "{$name} Environment Monitor", 'device_uid' => 'ENC-'.str($name)->slug('-')->upper().'-01', 'battery_pct' => 94, 'last_seen_at' => now()]);
            SensorReading::query()->create(['device_id' => $device->id, 'type' => 'temperature', 'value' => 28 + ($index % 5), 'recorded_at' => now()]);
            SensorReading::query()->create(['device_id' => $device->id, 'type' => 'humidity', 'value' => 76 + ($index % 8), 'recorded_at' => now()]);
        }
    }
}
