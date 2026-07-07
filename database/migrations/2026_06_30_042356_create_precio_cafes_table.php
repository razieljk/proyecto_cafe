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
        Schema::create('precios_cafe', function (Blueprint $table) {
            $table->id();
            $table->date('fecha')->unique();
            $table->decimal('precio_por_kg', 8, 2);
            $table->string('tipo_cafe')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('precios_cafe');
    }
};
