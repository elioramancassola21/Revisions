@php
    $libelles = ['texte' => 'Texte', 'definition' => 'Définition', 'notion' => 'Notion'];
@endphp

<div class="bloc bloc-{{ $bloc->type }}" id="bloc-{{ $bloc->id }}">
    <div class="bloc-tete">
        <div>
            <span class="type-tag">{{ $libelles[$bloc->type] }}</span>
            @if ($bloc->titre !== '')
                <h3>{{ $bloc->titre }}</h3>
            @endif
        </div>

        <div class="droite">
            @if ($bloc->type !== 'texte')
                <span class="badge badge-{{ $bloc->statut }}">{{ \App\Models\Fiche::STATUTS[$bloc->statut] }}</span>
            @endif

            <div class="deplacer">
                @unless ($premier)
                    <form method="POST" action="{{ route('blocs.monter', $bloc) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="icone" title="Monter" aria-label="Monter">↑</button>
                    </form>
                @endunless
                @unless ($dernier)
                    <form method="POST" action="{{ route('blocs.descendre', $bloc) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="icone" title="Descendre" aria-label="Descendre">↓</button>
                    </form>
                @endunless
            </div>
        </div>
    </div>

    <div class="bloc-contenu">{!! nl2br(e($bloc->contenu)) !!}</div>

    @if ($bloc->type !== 'texte')
        <form method="POST" action="{{ route('blocs.statut', $bloc) }}" class="statuts statuts-petits">
            @csrf
            @method('PATCH')
            @foreach (\App\Models\Fiche::STATUTS as $valeur => $libelle)
                <button type="submit" name="statut" value="{{ $valeur }}"
                        class="{{ $bloc->statut === $valeur ? 'actif' : '' }}">{{ $libelle }}</button>
            @endforeach
        </form>
    @endif

    <div class="bloc-actions">
        <details @if ($errors->hasBag('bloc_'.$bloc->id)) open @endif>
            <summary>Modifier</summary>
            <form method="POST" action="{{ route('blocs.update', $bloc) }}">
                @csrf
                @method('PUT')
                <input type="text" name="titre" value="{{ $bloc->titre }}"
                       placeholder="{{ $bloc->type === 'texte' ? 'Titre (facultatif)' : 'Titre' }}">
                @error('titre', 'bloc_'.$bloc->id) <span class="error">{{ $message }}</span> @enderror
                <textarea name="contenu" rows="5">{{ $bloc->contenu }}</textarea>
                @error('contenu', 'bloc_'.$bloc->id) <span class="error">{{ $message }}</span> @enderror
                <button type="submit">Enregistrer</button>
            </form>
        </details>

        <form method="POST" action="{{ route('blocs.destroy', $bloc) }}"
              onsubmit="return confirm('Supprimer ce bloc ?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="danger">Supprimer</button>
        </form>
    </div>
</div>