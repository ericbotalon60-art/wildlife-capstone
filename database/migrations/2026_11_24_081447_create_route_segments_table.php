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
        Schema::create('route_segments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_node_id')->constrained('route_nodes')->cascadeOnDelete();
            $table->foreignId('to_node_id')->constrained('route_nodes')->cascadeOnDelete();
            $table->string('name')->nullable();
            $table->json('geometry')->nullable();
            $table->boolean('is_bidirectional')->default(true);
            $table->boolean('is_open')->default(true);
            $table->timestamps();

            $table->index(['is_open', 'from_node_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('route_segments');
    }
};
