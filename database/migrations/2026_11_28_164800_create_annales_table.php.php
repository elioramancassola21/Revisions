<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('annales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('matiere_id')->constrained()->cascadeOnDelete();
            $table->string('titre');
            $table->unsignedSmallInteger('annee')->nullable();
            $table->string('sujet_nom');
            $table->string('sujet_chemin');
            $table->string('correction_nom')->nullable();
            $table->string('correction_chemin')->nullable();
            $table->boolean('faite')->default(false);
            $table->timestamp('faite_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('annale');
    }
};
