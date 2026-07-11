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
        Schema::create('configuraciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empresa_id')
                ->constrained()
                ->onDelete('cascade');
            $table->boolean('alertas_stock')->default(true);
            $table->boolean('movimientos')->default(false);
            $table->boolean('productos_nuevos')->default(true);
            $table->boolean('correo_alertas')->default(true);
            $table->boolean('correo_movimientos')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('configuraciones');
    }
};
