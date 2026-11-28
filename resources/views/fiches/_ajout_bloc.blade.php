<details class="ajout" @if ($errors->hasBag('nouveau_'.$type)) open @endif>
    <summary>+ {{ $label }}</summary>
    <form method="POST" action="{{ route('blocs.store', $fiche) }}">
        @csrf
        <input type="hidden" name="type" value="{{ $type }}">

        <input type="text" name="titre" placeholder="{{ $champ }}"
               value="{{ old('type') === $type ? old('titre') : '' }}">
        @error('titre', 'nouveau_'.$type) <span class="error">{{ $message }}</span> @enderror

        <textarea name="contenu" rows="{{ $type === 'texte' ? 6 : 4 }}" placeholder="{{ $placeholder }}">{{ old('type') === $type ? old('contenu') : '' }}</textarea>
        @error('contenu', 'nouveau_'.$type) <span class="error">{{ $message }}</span> @enderror

        <button type="submit">Ajouter</button>
    </form>
</details>