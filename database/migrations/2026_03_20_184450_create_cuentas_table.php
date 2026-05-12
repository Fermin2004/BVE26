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
        Schema::create('cuentas', function (Blueprint $table) {
            $table->id('id_cuenta');
            $table->foreignId('id_cliente')->constrained('clientes', 'id_cliente')->onUpdate('cascade')->onDelete('cascade');
            $table->string('IBAN')->unique();
            $table->decimal('Saldo', 15, 2)->default(0);
            $table->date('Fec_creacion');
            $table->date('Ultimo_acceso');
            $table->string('Tipo_cuenta');
            $table->string('Estado');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cuentas');
    }
};
