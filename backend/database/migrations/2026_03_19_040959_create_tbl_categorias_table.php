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
            Schema::create('tblCategorias', function (Blueprint $table) {
            $table->id('id_categoria'); // Crea la clave primaria automática
            $table->string('nombre', 100);
            $table->text('descripcion')->nullable(); // Nullable significa que puede ir vacío
            $table->timestamps(); // Crea created_at y updated_at automáticamente
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_categorias');
    }
};
