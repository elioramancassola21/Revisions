@extends('template')

@section('breadcrumb')
    Ressources pour le BTS › Annales
@endsection

@section('content')
    <h1>Annales</h1>

    <details class="ajout" @if ($errors->any()) open @endif>
        <summary>+ Ajouter une annale</summary>
        <form method="POST" action="{{ route('annales.store') }}" enctype="multipart/form-data">
            @csrf
            <select name="matiere_id">
                <option value="">Choisir une matière</option>
                @foreach ($matieres as $matiere)
                    <option value="{{ $matiere->id }}" @selected(old('matiere_id') == $matiere->id)>{{ $matiere->nom }}</option>
                @endforeach
            </select>
            @error('matiere_id') <span class="error">{{ $message }}</span> @enderror

            <input type="text" name="titre" value="{{ old('titre') }}" placeholder="Titre (ex : Sujet E22 session 2024)">
            @error('titre') <span class="error">{{ $message }}</span> @enderror

            <div class="ligne-form">
                <label>Année <input type="number" name="annee" value="{{ old('annee') }}" min="2000" max="2100"></label>
            </div>
            @error('annee') <span class="error">{{ $message }}</span> @enderror

            <label class="champ-fichier">Sujet (PDF)
                <input type="file" name="sujet" accept="application/pdf">
            </label>
            @error('sujet') <span class="error">{{ $message }}</span> @enderror

            <label class="champ-fichier">Correction (PDF, facultative)
                <input type="file" name="correction" accept="application/pdf">
            </label>
            @error('correction') <span class="error">{{ $message }}</span> @enderror

            <button type="submit">Ajouter</button>
        </form>
    </details>

    @foreach ($matieres as $matiere)
        @if ($matiere->annales->isNotEmpty())
            <h2>
                <span class="pastille" style="background: {{ $matiere->couleur }}"></span>
                {{ $matiere->nom }}
            </h2>
            <ul>
                @foreach ($matiere->annales as $annale)
                    <li>
                        <a href="{{ route('annales.show', $annale) }}">{{ $annale->titre }}</a>
                        @if ($annale->annee) <small>{{ $annale->annee }}</small> @endif
                        <span class="badge badge-{{ $annale->statut }}">{{ \App\Models\Annale::STATUTS[$annale->statut] }}</span>
                        @if ($annale->tentatives->isNotEmpty())
                            <small>{{ $annale->tentatives->count() }} tentative{{ $annale->tentatives->count() > 1 ? 's' : '' }}</small>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    @endforeach

    @if ($matieres->every(fn ($m) => $m->annales->isEmpty()))
        <p>Aucune annale pour l'instant. Ajoute ton premier sujet avec le bouton ci-dessus.</p>
    @endif
@endsection