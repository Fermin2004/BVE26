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
        Schema::create('buzons', function (Blueprint $table) {
            $table->id('id_mensaje');
            $table->foreignId('id_cuenta')->constrained('cuentas', 'id_cuenta')->onUpdate('cascade')->onDelete('cascade');
            $table->string('Asunto');
            $table->text('Contenido');
            $table->date('Fecha_envio');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buzons');
    }
};
