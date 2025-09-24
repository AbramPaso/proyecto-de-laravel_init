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
        Schema::create('productos', function (Blueprint $table) {
            $table->id(); // id: entero, autoincrementable, clave primaria
            $table->string('nombre'); // nombre del producto
            $table->text('descripcion'); // descripción del producto
            $table->decimal('precio', 10, 2); // precio del producto
            $table->integer('stock'); // cantidad disponible en inventario
            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
