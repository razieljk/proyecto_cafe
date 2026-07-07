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
    Schema::create('ventas', function (Blueprint $table) {
        $table->id();
        $table->foreignId('cosecha_id')->constrained('cosechas')->onDelete('cascade');
        $table->string('comprador');
        $table->decimal('kg_vendidos', 8, 2);
        $table->decimal('precio_por_kg', 8, 2);
        $table->date('fecha_venta');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('ventas');
}
};
