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
    Schema::create('aplicaciones', function (Blueprint $table) {
        $table->id();
        $table->foreignId('lote_id')->constrained('lotes')->onDelete('cascade');
        $table->foreignId('trabajador_id')->constrained('trabajadores')->onDelete('cascade');
        $table->enum('tipo', ['fumigacion', 'fertilizacion', 'abono']);
        $table->string('producto');
        $table->decimal('cantidad', 8, 2)->nullable();
        $table->date('fecha');
        $table->decimal('costo', 10, 2)->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aplicaciones');
    }
};
