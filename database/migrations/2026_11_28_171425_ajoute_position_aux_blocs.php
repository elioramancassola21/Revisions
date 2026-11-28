<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blocs', function (Blueprint $table) {
            $table->unsignedInteger('position')->default(0);
        });

        // Les blocs existants gardent leur ordre de création
        DB::table('blocs')->update(['position' => DB::raw('id')]);

        // Le texte libre de chaque fiche devient un bloc « texte », placé en premier
        $fiches = DB::table('fiches')
            ->whereNotNull('contenu')
            ->where('contenu', '!=', '')
            ->get();

        foreach ($fiches as $fiche) {
            DB::table('blocs')->insert([
                'fiche_id'   => $fiche->id,
                'type'       => 'texte',
                'titre'      => '',
                'contenu'    => $fiche->contenu,
                'statut'     => 'a_reviser',
                'position'   => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('blocs')->where('type', 'texte')->delete();

        Schema::table('blocs', function (Blueprint $table) {
            $table->dropColumn('position');
        });
    }
};