<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('route_nodes', function (Blueprint $table) {
            $table->unsignedBigInteger('osm_node_id')->nullable()->unique()->after('id');
        });

        Schema::table('route_segments', function (Blueprint $table) {
            $table->unsignedBigInteger('osm_way_id')->nullable()->after('id');
            $table->unsignedInteger('osm_segment_index')->nullable()->after('osm_way_id');
            $table->unique(['osm_way_id', 'osm_segment_index']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('route_segments', function (Blueprint $table) {
            $table->dropUnique(['osm_way_id', 'osm_segment_index']);
            $table->dropColumn(['osm_way_id', 'osm_segment_index']);
        });

        Schema::table('route_nodes', function (Blueprint $table) {
            $table->dropUnique(['osm_node_id']);
            $table->dropColumn('osm_node_id');
        });
    }
};
