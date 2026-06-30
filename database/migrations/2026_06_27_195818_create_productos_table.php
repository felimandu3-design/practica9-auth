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
        $table->id();
        $table->string('nombre', 150);          // <-- Agregar esto
        $table->text('descripcion')->nullable(); // <-- Agregar esto
        $table->decimal('precio', 10, 2);       // <-- Agregar esto
        $table->integer('stock')->default(0);    // <-- Agregar esto
        $table->timestamps();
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
