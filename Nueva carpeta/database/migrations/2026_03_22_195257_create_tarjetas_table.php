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
        Schema::create('tarjetas', function (Blueprint $table) {
            $table->id('id_tarjeta');
            $table->foreignId('id_cuenta')->constrained('cuentas', 'id_cuenta')->onUpdate('cascade')->onDelete('cascade');
            $table->string('PAN')->unique();
            $table->decimal('Saldo', 15, 2)->default(0);
            $table->string('Tipo_tarjeta');
            $table->integer('PIN');
            $table->date('Fec_expiracion');
            $table->string('Estado');
            $table->string('Formato');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tarjetas');
    }
};
