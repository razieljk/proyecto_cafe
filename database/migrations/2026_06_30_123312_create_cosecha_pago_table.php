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
        Schema::create('cosecha_pago', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cosecha_id')->constrained('cosechas')->onDelete('cascade');
            $table->foreignId('pago_id')->constrained('pagos')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cosecha_pago');
    }
};
