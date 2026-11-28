@extends('template')

@section('breadcrumb')
    Ressources pour le BTS › Matières
@endsection

@section('content')
    <h1>Matières</h1>

    <form method="POST" action="{{ route('matieres.store') }}">
        @csrf
        <input type="text" name="nom" value="{{ old('nom') }}" placeholder="Nouvelle matière">
        @error('nom') <span class="error">{{ $message }}</span> @enderror

        <div class="ligne-form">
            <label>Couleur <input type="color" name="couleur" value="{{ old('couleur', '#6b9e78') }}"></label>
            <label>Épreuve <input type="date" name="date_epreuve" value="{{ old('date_epreuve') }}"></label>
            <button type="submit">+ Ajouter</button>
        </div>
        @error('couleur') <span class="error">{{ $message }}</span> @enderror
        @error('date_epreuve') <span class="error">{{ $message }}</span> @enderror
    </form>

    <ul>
        @foreach ($matieres as $matiere)
            <li>
                <span class="pastille" style="background: {{ $matiere->couleur }}"></span>
                <a href="{{ route('matieres.fiches.index', $matiere) }}">{{ $matiere->nom }}</a>
                @if ($matiere->echeance)
                    <small class="echeance">{{ $matiere->echeance }}</small>
                @endif

                <details>
                    <summary>Modifier</summary>
                    <form method="POST" action="{{ route('matieres.update', $matiere) }}">
                        @csrf
                        @method('PUT')
                        <input type="text" name="nom" value="{{ $matiere->nom }}">
                        <div class="ligne-form">
                            <label>Couleur <input type="color" name="couleur" value="{{ $matiere->couleur }}"></label>
                            <label>Épreuve
                                <input type="date" name="date_epreuve"
                                       value="{{ $matiere->date_epreuve?->format('Y-m-d') }}">
                            </label>
                            <button type="submit">Enregistrer</button>
                        </div>
                    </form>
                </details>

                <form method="POST" action="{{ route('matieres.destroy', $matiere) }}"
                      onsubmit="return confirm('Supprimer cette matière et toutes ses fiches ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="danger">Supprimer</button>
                </form>
            </li>
        @endforeach
    </ul>
@endsection