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
        Schema::create('historial_moderacion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reflexion_id')->constrained('reflexion');
            $table->string('estado_anterior');
            $table->string('estado_nuevo');
            $table->string('actor');
            $table->foreignId('administrador_id')->nullable()->constrained('administrador');
            $table->string('motivo')->nullable();
            $table->datetime('fecha')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historial_moderacion');
    }
};
