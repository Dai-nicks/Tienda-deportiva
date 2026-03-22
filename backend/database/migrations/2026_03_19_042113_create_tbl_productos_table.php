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
            Schema::create('tblProductos', function (Blueprint $table) {
            $table->id('id_producto');
            
            // LLAVE FORÁNEA: Conexión con Categorías
            $table->unsignedBigInteger('id_categoria');
            $table->foreign('id_categoria')->references('id_categoria')->on('tblCategorias');

            $table->string('nombre', 100);
            $table->text('descripcion')->nullable();
            $table->decimal('precio_base', 10, 2); // Precio: 10 dígitos totales, 2 decimales (ej: 99999999.99)
            $table->integer('stock')->default(0);
            $table->string('talla', 10)->nullable();
            $table->string('color', 50)->nullable();
            $table->boolean('estado')->default(true); // Activo o Inactivo
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_productos');
    }
};
