@extends('template')

@section('breadcrumb')
    Ressources pour le BTS › <a href="{{ route('matieres.index') }}">Matières</a> › {{ $matiere->nom }}
@endsection

@section('content')
<h1>Fiches de {{ $matiere->nom }}</h1>

<h2>Nouveau thème</h2>
<form method="POST" action="{{ route('matieres.themes.store', $matiere) }}">
    @csrf
    <div class="ligne-form">
        <input type="text" name="nom" value="{{ old('nom') }}" placeholder="Ex : Modèle OSI">
        <button type="submit">+ Thème</button>
    </div>
    @error('nom') <span class="error">{{ $message }}</span> @enderror
</form>

<h2>Nouvelle fiche</h2>
<form method="POST" action="{{ route('matieres.fiches.store', $matiere) }}">
    @csrf
    <input type="text" name="titre" value="{{ old('titre') }}" placeholder="Titre de la fiche">
    @error('titre') <span class="error">{{ $message }}</span> @enderror

    @include('fiches._emplacement')

    <textarea name="contenu" rows="4" placeholder="Contenu (facultatif)">{{ old('contenu') }}</textarea>
    @error('contenu') <span class="error">{{ $message }}</span> @enderror
    <button type="submit">+ Fiche</button>
</form>

@foreach ($themes as $theme)
<div class="theme-tete">
    <h2>{{ $theme->nom }}</h2>

    <details>
        <summary>Renommer</summary>
        <form method="POST" action="{{ route('matieres.themes.update', [$matiere, $theme]) }}">
            @csrf
            @method('PUT')
            <input type="text" name="nom" value="{{ $theme->nom }}">
            @error('nom', 'theme_' . $theme->id) <span class="error">{{ $message }}</span> @enderror
            <button type="submit">Enregistrer</button>
        </form>
    </details>

    <form method="POST" action="{{ route('matieres.themes.destroy', [$matiere, $theme]) }}"
        onsubmit="return confirm('Supprimer ce thème et ses chapitres ? Les fiches seront conservées.')">
        @csrf
        @method('DELETE')
        <button type="submit" class="danger">Supprimer</button>
    </form>
</div>

{{-- fiches du thème qui ne sont dans aucun chapitre --}}
@php($fichesDuTheme = $theme->fiches->whereNull('chapitre_id'))
@if ($fichesDuTheme->isNotEmpty() || $theme->chapitres->isEmpty())
    <ul>
        @forelse ($fichesDuTheme as $fiche)
            @include('fiches._fiche')
        @empty
            <li>Aucune fiche dans ce thème.</li>
        @endforelse
    </ul>
@endif

@foreach ($theme->chapitres as $chapitre)
    <div class="chapitre-tete">
        <h3>{{ $chapitre->nom }}</h3>

        <details>
            <summary>Renommer</summary>
            <form method="POST" action="{{ route('chapitres.update', $chapitre) }}">
                @csrf
                @method('PUT')
                <input type="text" name="nom" value="{{ $chapitre->nom }}">
                @error('nom', 'chapitre_' . $chapitre->id) <span class="error">{{ $message }}</span> @enderror
                <button type="submit">Enregistrer</button>
            </form>
        </details>

        <form method="POST" action="{{ route('chapitres.destroy', $chapitre) }}"
            onsubmit="return confirm('Supprimer ce chapitre ? Ses fiches seront conservées dans le thème.')">
            @csrf
            @method('DELETE')
            <button type="submit" class="danger">Supprimer</button>
        </form>
    </div>

    <ul>
        @forelse ($chapitre->fiches as $fiche)
            @include('fiches._fiche')
        @empty
            <li>Aucune fiche dans ce chapitre.</li>
        @endforelse
    </ul>
@endforeach

<details class="ajout" @if ($errors->hasBag('nouveau_chapitre_' . $theme->id)) open @endif>
    <summary>+ Ajouter un chapitre à « {{ $theme->nom }} »</summary>
    <form method="POST" action="{{ route('chapitres.store', $theme) }}">
        @csrf
        <input type="text" name="nom" placeholder="Nom du chapitre">
        @error('nom', 'nouveau_chapitre_' . $theme->id) <span class="error">{{ $message }}</span> @enderror
        <button type="submit">Ajouter</button>
    </form>
</details>
@endforeach

@if ($sansTheme->isNotEmpty() || $themes->isEmpty())
    <h2>Sans thème</h2>
    <ul>
        @forelse ($sansTheme as $fiche)
            @include('fiches._fiche')
        @empty
            <li>Aucune fiche pour cette matière.</li>
        @endforelse
    </ul>
@endif
@endsection