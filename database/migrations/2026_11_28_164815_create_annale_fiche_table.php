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
        Schema::create('annale_fiche', function (Blueprint $table) {
            $table->id();
            $table->foreignId('annale_id')->constrained()->cascadeOnDelete();
            $table->foreignId('fiche_id')->constrained()->cascadeOnDelete();
            $table->unique(['annale_id', 'fiche_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('annale_fiche');
    }
};
