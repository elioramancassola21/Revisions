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
        Schema::table('fiches', function (Blueprint $table) {
            $table->foreignId('chapitre_id')->nullable()->constrained()->nullOnDelete();
        });

        Schema::table('blocs', function (Blueprint $table) {
            $table->string('statut')->default('a_reviser');
            $table->timestamp('derniere_revision_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('fiches', function (Blueprint $table) {
            $table->dropConstrainedForeignId('chapitre_id');
        });

        Schema::table('blocs', function (Blueprint $table) {
            $table->dropColumn(['statut', 'derniere_revision_at']);
        });
    }
};
