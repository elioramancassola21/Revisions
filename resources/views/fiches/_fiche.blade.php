<li>
    <a href="{{ route('matieres.fiches.show', [$matiere, $fiche]) }}">{{ $fiche->titre }}</a>
    <span class="badge badge-{{ $fiche->statut }}">{{ \App\Models\Fiche::STATUTS[$fiche->statut] }}</span>
</li>