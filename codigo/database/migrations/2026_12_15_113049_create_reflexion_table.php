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
        Schema::create('reflexion', function (Blueprint $table) {
    $table->id();
    $table->string('texto')->nullable();
    $table->string('estado')->default('pendiente');
    $table->char('codigo_hash', 64)->unique();
    $table->dateTime('creada_en')->useCurrent();
    $table->dateTime('actualizada_en')->nullable();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reflexion');
    }
};
