<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');       // Nombre
            $table->string('last_name');        // Apellido
            $table->integer('age')->nullable(); // Edad
            $table->enum('gender', ['M', 'F', 'O'])->nullable(); // M/F/Otro
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('diagnosis')->nullable();
            $table->date('admitted_at')->nullable();  // Fecha de ingreso
            $table->date('released_at')->nullable();  // Fecha de alta
            $table->text('notes')->nullable();        // Notas
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
