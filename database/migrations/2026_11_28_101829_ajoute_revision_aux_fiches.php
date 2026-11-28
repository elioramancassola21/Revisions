<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fiches', function (Blueprint $table) {
            $table->timestamp('derniere_revision_at')->nullable();
        });

        DB::table('fiches')->where('statut', 'a_revoir')->update(['statut' => 'a_reviser']);
    }

    public function down(): void
    {
        Schema::table('fiches', function (Blueprint $table) {
            $table->dropColumn('derniere_revision_at');
        });
    }
};