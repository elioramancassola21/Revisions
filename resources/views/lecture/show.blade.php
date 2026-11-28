@extends('template')

@section('breadcrumb')
    Ressources pour le BTS ›
    <a href="{{ route('lecture.index') }}">Fiches</a> ›
    {{ $fiche->matiere->nom }}
    @if ($fiche->theme) › {{ $fiche->theme->nom }} @endif
    @if ($fiche->chapitre) › {{ $fiche->chapitre->nom }} @endif
@endsection

@section('content')
    <article class="feuille">
        <p class="feuille-matiere">
            <span class="pastille" style="background: {{ $fiche->matiere->couleur }}"></span>
            {{ $fiche->matiere->nom }}
            @if ($fiche->theme) · {{ $fiche->theme->nom }} @endif
            @if ($fiche->chapitre) · {{ $fiche->chapitre->nom }} @endif
        </p>

        <h1>{{ $fiche->titre }}</h1>

        <p>
            <span class="badge badge-{{ $fiche->statut }}">{{ \App\Models\Fiche::STATUTS[$fiche->statut] }}</span>
            <small>
                Dernière révision :
                {{ $fiche->derniere_revision_at ? $fiche->derniere_revision_at->format('d/m/Y') : 'jamais' }}
            </small>
        </p>

        <form method="POST" action="{{ route('matieres.fiches.statut', [$fiche->matiere, $fiche]) }}" class="statuts">
            @csrf
            @method('PATCH')
            @foreach (\App\Models\Fiche::STATUTS as $valeur => $libelle)
                <button type="submit" name="statut" value="{{ $valeur }}"
                    class="{{ $fiche->statut === $valeur ? 'actif' : '' }}">{{ $libelle }}</button>
            @endforeach
        </form>

        @foreach ($fiche->blocs as $bloc)
            @include('lecture._bloc')
        @endforeach

        @if ($fiche->documents->isNotEmpty())
            <h2>Documents</h2>
            <ul>
                @foreach ($fiche->documents as $document)
                    <li>
                        <a href="{{ $document->url }}" target="_blank" rel="noopener">{{ $document->nom }}</a>
                    </li>
                @endforeach
            </ul>
        @endif

        @if ($fiche->annales->isNotEmpty())
            <h2>Annales liées</h2>
            <ul>
                @foreach ($fiche->annales as $annale)
                    <li>
                        <a href="{{ route('annales.show', $annale) }}">{{ $annale->titre }}</a>
                        <span class="badge badge-{{ $annale->statut }}">{{ \App\Models\Annale::STATUTS[$annale->statut] }}</span>
                    </li>
                @endforeach
            </ul>
        @endif

        <p class="feuille-pied">
            <a href="{{ route('lecture.index') }}">← Toutes les fiches</a>
            <a href="{{ route('matieres.fiches.show', [$fiche->matiere, $fiche]) }}">Modifier cette fiche</a>
        </p>
    </article>
@endsection