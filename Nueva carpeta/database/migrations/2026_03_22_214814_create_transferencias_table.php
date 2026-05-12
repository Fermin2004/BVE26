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
        Schema::create('transferencias', function (Blueprint $table) {
            $table->id('id_transferencia');
            $table->foreignId('cuenta_origen_id')->constrained('cuentas', 'id_cuenta')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('cuenta_destino_id')->constrained('cuentas', 'id_cuenta')->onDelete('cascade')->onUpdate('cascade');
            $table->decimal('Importe', 15, 2);
            $table->date('Fecha');
            $table->decimal('Extras', 15, 2)->default(0);
            $table->string('Notas')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transferencias');
    }
};
