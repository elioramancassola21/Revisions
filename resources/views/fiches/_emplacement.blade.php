@php
    $themeActuel = old('theme_id', $fiche->theme_id ?? null);
    $chapitreActuel = old('chapitre_id', $fiche->chapitre_id ?? null);
@endphp

<select name="theme_id">
    <option value="">Sans thème</option>
    @foreach ($themes as $theme)
        <option value="{{ $theme->id }}" @selected($themeActuel == $theme->id)>{{ $theme->nom }}</option>
    @endforeach
</select>
@error('theme_id') <span class="error">{{ $message }}</span> @enderror

<select name="chapitre_id">
    <option value="">Sans chapitre</option>
    @foreach ($themes as $theme)
        @if ($theme->chapitres->isNotEmpty())
            <optgroup label="{{ $theme->nom }}">
                @foreach ($theme->chapitres as $chapitre)
                    <option value="{{ $chapitre->id }}" @selected($chapitreActuel == $chapitre->id)>
                        {{ $chapitre->nom }}
                    </option>
                @endforeach
            </optgroup>
        @endif
    @endforeach
</select>
@error('chapitre_id') <span class="error">{{ $message }}</span> @enderror