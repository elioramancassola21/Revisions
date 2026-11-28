@if ($bloc->type === 'texte')
    <div class="feuille-texte" id="bloc-{{ $bloc->id }}">
        @if ($bloc->titre !== '')
            <h3>{{ $bloc->titre }}</h3>
        @endif
        {!! nl2br(e($bloc->contenu)) !!}
    </div>
@else
    <div class="bloc bloc-{{ $bloc->type }}" id="bloc-{{ $bloc->id }}">
        <div class="bloc-tete">
            <div>
                <span class="type-tag">{{ $bloc->type === 'definition' ? 'Définition' : 'Notion' }}</span>
                <h3>{{ $bloc->titre }}</h3>
            </div>
            <span class="badge badge-{{ $bloc->statut }}">{{ \App\Models\Fiche::STATUTS[$bloc->statut] }}</span>
        </div>

        <div>{!! nl2br(e($bloc->contenu)) !!}</div>

        <form method="POST" action="{{ route('blocs.statut', $bloc) }}" class="statuts statuts-petits">
            @csrf
            @method('PATCH')
            @foreach (\App\Models\Fiche::STATUTS as $valeur => $libelle)
                <button type="submit" name="statut" value="{{ $valeur }}"
                        class="{{ $bloc->statut === $valeur ? 'actif' : '' }}">{{ $libelle }}</button>
            @endforeach
        </form>
    </div>
@endif