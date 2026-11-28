<li>
    <a href="{{ route('lecture.show', $fiche) }}">{{ $fiche->titre }}</a>
    <span class="badge badge-{{ $fiche->statut }}">{{ \App\Models\Fiche::STATUTS[$fiche->statut] }}</span>
</li>