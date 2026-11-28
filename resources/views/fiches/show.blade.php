@extends('template')

@section('breadcrumb')
    Ressources pour le BTS ›
    <a href="{{ route('matieres.index') }}">Matières</a> ›
    @if ($fiche->theme) {{ $fiche->theme->nom }} › @endif
    <a href="{{ route('matieres.fiches.index', $matiere) }}">{{ $matiere->nom }}</a> ›
    {{ $fiche->titre }}
@endsection

@section('content')
    <h1>{{ $fiche->titre }}</h1>
    <p><a href="{{ route('lecture.show', $fiche) }}">Voir en mode lecture</a></p>

    <p>
        <span class="badge badge-{{ $fiche->statut }}">{{ \App\Models\Fiche::STATUTS[$fiche->statut] }}</span>
        <small>
            Dernière révision :
            {{ $fiche->derniere_revision_at ? $fiche->derniere_revision_at->format('d/m/Y') : 'jamais' }}
        </small>
    </p>

    <form method="POST" action="{{ route('matieres.fiches.statut', [$matiere, $fiche]) }}" class="statuts">
        @csrf
        @method('PATCH')
        @foreach (\App\Models\Fiche::STATUTS as $valeur => $libelle)
            <button type="submit" name="statut" value="{{ $valeur }}" class="{{ $fiche->statut === $valeur ? 'actif' : '' }}">
                {{ $libelle }}
            </button>
        @endforeach
    </form>

    <h2>Contenu</h2>

    @forelse ($blocs as $bloc)
        @include('fiches._bloc', ['premier' => $loop->first, 'dernier' => $loop->last])
    @empty
        <p class="indice">Cette fiche est vide. Ajoute un texte, une définition ou une notion.</p>
    @endforelse

    <div class="ajouts">
        @include('fiches._ajout_bloc', [
            'type' => 'texte',
            'label' => 'Texte',
            'champ' => 'Titre (facultatif)',
            'placeholder' => 'Ton texte',
        ])
        @include('fiches._ajout_bloc', [
            'type' => 'definition',
            'label' => 'Définition',
            'champ' => 'Terme',
            'placeholder' => 'Explication',
        ])
        @include('fiches._ajout_bloc', [
            'type' => 'notion',
            'label' => 'Notion',
            'champ' => 'Titre de la notion',
            'placeholder' => 'Explication',
        ])
    </div>

    <h2>Documents</h2>
    <ul>
        @forelse ($documents as $document)
            <li>
                <a href="{{ $document->url }}" target="_blank" rel="noopener">{{ $document->nom }}</a>
                <form method="POST" action="{{ route('documents.destroy', $document) }}"
                    onsubmit="return confirm('Supprimer ce document ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="danger">Supprimer</button>
                </form>
            </li>
        @empty
            <li>Aucun document.</li>
        @endforelse
    </ul>

    <details class="ajout" @if ($errors->has('fichier')) open @endif>
        <summary>+ Ajouter un document</summary>
        <form method="POST" action="{{ route('documents.store', $fiche) }}" enctype="multipart/form-data">
            @csrf
            <input type="file" name="fichier">
            @error('fichier') <span class="error">{{ $message }}</span> @enderror
            <button type="submit">Envoyer</button>
        </form>
    </details>

    <details>
        <summary>Modifier</summary>
        <form method="POST" action="{{ route('matieres.fiches.update', [$matiere, $fiche]) }}">
            @csrf
            @method('PUT')
            <input type="text" name="titre" value="{{ old('titre', $fiche->titre) }}">
            @error('titre') <span class="error">{{ $message }}</span> @enderror
            <br>
            @include('fiches._emplacement')
            <textarea name="contenu" rows="8">{{ old('contenu', $fiche->contenu) }}</textarea>
            @error('contenu') <span class="error">{{ $message }}</span> @enderror
            <br>
            <button type="submit">Enregistrer</button>
        </form>
    </details>

    <form method="POST" action="{{ route('matieres.fiches.destroy', [$matiere, $fiche]) }}"
        onsubmit="return confirm('Supprimer cette fiche ?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="danger">Supprimer</button>
    </form>
@endsection