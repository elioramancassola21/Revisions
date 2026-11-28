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
        Schema::create('tentatives', function (Blueprint $table) {
            $table->id();
            $table->foreignId('annale_id')->constrained()->cascadeOnDelete();
            $table->date('realisee_le');
            $table->unsignedSmallInteger('duree_minutes')->nullable();
            $table->decimal('note', 4, 1)->nullable();
            $table->unsignedTinyInteger('confiance');
            $table->text('points_forts')->nullable();
            $table->text('points_a_revoir')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tentatives');
    }
};
