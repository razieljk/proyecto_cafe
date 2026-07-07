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
    Schema::create('lotes', function (Blueprint $table) {
        $table->id();
        $table->foreignId('finca_id')->constrained('fincas')->onDelete('cascade');
        $table->string('nombre');
        $table->string('variedad')->nullable();
        $table->integer('num_arboles')->nullable();
        $table->date('fecha_siembra')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lotes');
    }
};
