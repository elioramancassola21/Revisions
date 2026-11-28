@extends('template')

@section('breadcrumb')
    Ressources pour le BTS › Fiches
@endsection

@section('content')
    <h1>Mes fiches</h1>
    <p class="intro">
        Mode lecture. Pour créer ou modifier une fiche, passe par
        <a href="{{ route('matieres.index') }}">Matières</a>.
    </p>

    @forelse ($matieres as $matiere)
        <section class="matiere-bloc">
            <h2>
                <span class="pastille" style="background: {{ $matiere->couleur }}"></span>
                {{ $matiere->nom }}
                @if ($matiere->echeance)
                    <small class="echeance">{{ $matiere->echeance }}</small>
                @endif
            </h2>

            @foreach ($matiere->themes->sortBy('nom') as $theme)
                @if ($theme->fiches->isNotEmpty())
                    <h3 class="lecture-theme">{{ $theme->nom }}</h3>

                    @php($sansChapitre = $theme->fiches->whereNull('chapitre_id'))
                    @if ($sansChapitre->isNotEmpty())
                        <ul>
                            @foreach ($sansChapitre->sortBy('titre') as $fiche)
                                @include('lecture._fiche')
                            @endforeach
                        </ul>
                    @endif

                    @foreach ($theme->chapitres as $chapitre)
                        @if ($chapitre->fiches->isNotEmpty())
                            <h4>{{ $chapitre->nom }}</h4>
                            <ul>
                                @foreach ($chapitre->fiches->sortBy('titre') as $fiche)
                                    @include('lecture._fiche')
                                @endforeach
                            </ul>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @php($sansTheme = $matiere->fiches->whereNull('theme_id'))
            @if ($sansTheme->isNotEmpty())
                <h3 class="lecture-theme">Sans thème</h3>
                <ul>
                    @foreach ($sansTheme->sortBy('titre') as $fiche)
                        @include('lecture._fiche')
                    @endforeach
                </ul>
            @endif
        </section>
    @empty
        <p>Aucune fiche pour l'instant. Commence par en créer une depuis <a href="{{ route('matieres.index') }}">Matières</a>.</p>
    @endforelse
@endsection