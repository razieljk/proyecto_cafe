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
    Schema::table('trabajadores', function (Blueprint $table) {
        $table->dropColumn('tarifa_por_kg');
    });
}

public function down(): void
{
    Schema::table('trabajadores', function (Blueprint $table) {
        $table->decimal('tarifa_por_kg', 8, 2)->nullable();
    });
}
};
