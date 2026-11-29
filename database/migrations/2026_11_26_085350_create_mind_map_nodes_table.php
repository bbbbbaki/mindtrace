
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mind_map_nodes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('mind_map_id')
                ->constrained('mind_maps')
                ->cascadeOnDelete();

            $table->string('title');
            $table->text('description')->nullable();

            // Координаты узла на рабочем пространстве
            $table->float('position_x')->default(0);
            $table->float('position_y')->default(0);

            // Цвет узла
            $table->string('color', 20)->default('#9b7bff');

            $table->timestamps();

            $table->index('mind_map_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mind_map_nodes');
    }
};
