<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('platos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('categoria');
            $table->decimal('precio', 8, 2);
            $table->boolean('disponible')->default(true);
            $table->integer('calorias');
            $table->timestamps();
        });

        DB::table('platos')->insert([
            [
                'nombre' => 'Paella valenciana',
                'categoria' => 'Arroces',
                'precio' => 14.50,
                'disponible' => true,
                'calorias' => 650,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Ensalada César',
                'categoria' => 'Ensaladas',
                'precio' => 8.90,
                'disponible' => true,
                'calorias' => 380,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Ternasco de Aragón',
                'categoria' => 'Carnes',
                'precio' => 18.00,
                'disponible' => true,
                'calorias' => 820,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Merluza a la plancha',
                'categoria' => 'Pescados',
                'precio' => 15.75,
                'disponible' => false,
                'calorias' => 410,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Tarta de queso',
                'categoria' => 'Postres',
                'precio' => 5.50,
                'disponible' => true,
                'calorias' => 490,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Croquetas de jamón',
                'categoria' => 'Entrantes',
                'precio' => 7.20,
                'disponible' => true,
                'calorias' => 340,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('platos');
    }
};
