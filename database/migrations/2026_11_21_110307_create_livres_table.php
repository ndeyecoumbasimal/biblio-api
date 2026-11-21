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
        Schema::create('livres', function (Blueprint $table) {
            $table->id();
            $table->foreignId('auteur_id')->constrained('auteurs')->restrictOnDelete();
            $table->string('titre');
            $table->string('isbn')->unique();
            $table->unsignedSmallInteger('annee')->nullable();
            $table->unsignedInteger('exemplaires')->default(1);
            $table->unsignedInteger('disponibles')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('livres');
    }
};
