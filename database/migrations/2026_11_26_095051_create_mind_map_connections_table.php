<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mind_map_connections', function (Blueprint $table) {
            $table->id();

            $table->foreignId('mind_map_id')
                ->constrained('mind_maps')
                ->cascadeOnDelete();

            $table->foreignId('from_node_id')
                ->constrained('mind_map_nodes')
                ->cascadeOnDelete();

            $table->foreignId('to_node_id')
                ->constrained('mind_map_nodes')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->index(['mind_map_id', 'from_node_id']);
            $table->index(['mind_map_id', 'to_node_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mind_map_connections');
    }
};
