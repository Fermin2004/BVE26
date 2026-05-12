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
        Schema::create('movimientos', function (Blueprint $table) {
            $table->id('id_movimiento');
            $table->foreignId('id_tarjeta')->constrained('tarjetas', 'id_tarjeta')->onUpdate('cascade')->onDelete('cascade');
            $table->string('Destino');
            $table->decimal('Cantidad', 10, 2);
            $table->date('Fecha_hora');
            $table->string('Nota')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimientos');
    }
};
