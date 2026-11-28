@extends('template')

@section('breadcrumb')
    Ressources pour le BTS ›
    <a href="{{ route('annales.index') }}">Annales</a> ›
    {{ $annale->titre }}
@endsection

@section('content')
    <article class="feuille">
        <p class="feuille-matiere">
            <span class="pastille" style="background: {{ $annale->matiere->couleur }}"></span>
            {{ $annale->matiere->nom }}
            @if ($annale->annee) · {{ $annale->annee }} @endif
        </p>

        <h1>{{ $annale->titre }}</h1>

        <p>
            <span class="badge badge-{{ $annale->statut }}">{{ \App\Models\Annale::STATUTS[$annale->statut] }}</span>
            @if ($annale->faite)
                <small>Faite le {{ $annale->faite_at->format('d/m/Y') }}</small>
            @endif
        </p>

        {{-- Fiches liées --}}
        @if ($annale->fiches->isNotEmpty())
            <h2>À relire avant</h2>
            <ul>
                @foreach ($annale->fiches as $fiche)
                    <li>
                        <a href="{{ route('lecture.show', $fiche) }}">{{ $fiche->titre }}</a>
                        <span class="badge badge-{{ $fiche->statut }}">{{ \App\Models\Fiche::STATUTS[$fiche->statut] }}</span>
                    </li>
                @endforeach
            </ul>
        @endif

        {{-- Sujet --}}
        <h2>Sujet</h2>
        <p><a href="{{ route('annales.sujet', $annale) }}" target="_blank" rel="noopener">Ouvrir le sujet (PDF)</a></p>
        <details>
            <summary>Afficher le sujet ici</summary>
            <iframe src="{{ route('annales.sujet', $annale) }}" class="pdf" title="Sujet" loading="lazy"></iframe>
        </details>

        @if (! $annale->faite)
            <form method="POST" action="{{ route('annales.faite', $annale) }}" class="action-faite">
                @csrf
                @method('PATCH')
                <button type="submit">J'ai fini : marquer comme faite</button>
            </form>
            <p class="indice">La correction et l'auto-évaluation s'ouvrent quand l'annale est marquée comme faite.</p>
        @else
            {{-- Correction --}}
            <h2>Correction</h2>
            @if ($annale->correction_chemin)
                <p><a href="{{ route('annales.correction', $annale) }}" target="_blank" rel="noopener">Ouvrir la correction (PDF)</a></p>
                <details>
                    <summary>Afficher la correction ici</summary>
                    <iframe src="{{ route('annales.correction', $annale) }}" class="pdf" title="Correction" loading="lazy"></iframe>
                </details>
            @else
                <p class="indice">Aucune correction n'a été ajoutée. Tu peux en envoyer une dans « Modifier l'annale » en bas de page.</p>
            @endif

            {{-- Nouvelle tentative --}}
            <h2>Ma tentative</h2>
            <details class="ajout" @if ($errors->hasBag('tentative')) open @endif>
                <summary>+ Enregistrer ma tentative</summary>
                <form method="POST" action="{{ route('tentatives.store', $annale) }}">
                    @csrf
                    <div class="ligne-form">
                        <label>Date <input type="date" name="realisee_le" value="{{ old('realisee_le', now()->format('Y-m-d')) }}"></label>
                        <label>Durée (min) <input type="number" name="duree_minutes" value="{{ old('duree_minutes') }}" min="1" max="600"></label>
                        <label>Note /20 <input type="number" name="note" value="{{ old('note') }}" min="0" max="20" step="0.5"></label>
                    </div>
                    @error('realisee_le', 'tentative') <span class="error">{{ $message }}</span> @enderror
                    @error('duree_minutes', 'tentative') <span class="error">{{ $message }}</span> @enderror
                    @error('note', 'tentative') <span class="error">{{ $message }}</span> @enderror

                    <h3>Auto-évaluation</h3>
                    <p class="indice">Mon niveau de confiance sur cette annale (1 = très fragile, 5 = solide)</p>
                    <div class="confiance">
                        @foreach (range(1, 5) as $n)
                            <label><input type="radio" name="confiance" value="{{ $n }}" @checked(old('confiance') == $n)> {{ $n }}</label>
                        @endforeach
                    </div>
                    @error('confiance', 'tentative') <span class="error">{{ $message }}</span> @enderror

                    <textarea name="points_forts" rows="3" placeholder="Ce qui a bien marché">{{ old('points_forts') }}</textarea>
                    @error('points_forts', 'tentative') <span class="error">{{ $message }}</span> @enderror

                    <textarea name="points_a_revoir" rows="3" placeholder="Ce que je dois revoir">{{ old('points_a_revoir') }}</textarea>
                    @error('points_a_revoir', 'tentative') <span class="error">{{ $message }}</span> @enderror

                    <button type="submit">Enregistrer</button>
                </form>
            </details>

            @foreach ($annale->tentatives as $tentative)
                <div class="bloc">
                    <div class="bloc-tete">
                        <h3>{{ $tentative->realisee_le->format('d/m/Y') }}</h3>
                        <span class="badge badge-confiance">Confiance {{ $tentative->confiance }}/5</span>
                    </div>

                    <p class="indice">
                        @if ($tentative->note !== null) Note : {{ $tentative->note }}/20 @endif
                        @if ($tentative->duree_minutes) · {{ $tentative->duree_minutes }} min @endif
                    </p>

                    @if ($tentative->points_forts)
                        <p><strong>Bien marché :</strong><br>{!! nl2br(e($tentative->points_forts)) !!}</p>
                    @endif
                    @if ($tentative->points_a_revoir)
                        <p><strong>À revoir :</strong><br>{!! nl2br(e($tentative->points_a_revoir)) !!}</p>
                    @endif

                    <form method="POST" action="{{ route('tentatives.destroy', $tentative) }}"
                          onsubmit="return confirm('Supprimer cette tentative ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="danger">Supprimer</button>
                    </form>
                </div>
            @endforeach

            <form method="POST" action="{{ route('annales.refaire', $annale) }}"
                  onsubmit="return confirm('La correction sera de nouveau masquée. Continuer ?')">
                @csrf
                @method('PATCH')
                <button type="submit" class="danger">Refaire cette annale</button>
            </form>
        @endif

        {{-- Réglages --}}
        <h2>Réglages</h2>

        <details>
            <summary>Choisir les fiches liées</summary>
            <form method="POST" action="{{ route('annales.fiches', $annale) }}">
                @csrf
                @method('PUT')
                @forelse ($fichesMatiere as $fiche)
                    <label class="case">
                        <input type="checkbox" name="fiches[]" value="{{ $fiche->id }}"
                               @checked($annale->fiches->contains($fiche->id))>
                        {{ $fiche->titre }}
                        @if ($fiche->theme) <small>{{ $fiche->theme->nom }}</small> @endif
                    </label>
                @empty
                    <p class="indice">Cette matière n'a pas encore de fiche.</p>
                @endforelse
                <button type="submit">Enregistrer</button>
            </form>
        </details>

        <details @if ($errors->has('titre') || $errors->has('annee') || $errors->has('sujet') || $errors->has('correction')) open @endif>
            <summary>Modifier l'annale</summary>
            <form method="POST" action="{{ route('annales.update', $annale) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="text" name="titre" value="{{ old('titre', $annale->titre) }}">
                @error('titre') <span class="error">{{ $message }}</span> @enderror

                <div class="ligne-form">
                    <label>Année <input type="number" name="annee" value="{{ old('annee', $annale->annee) }}" min="2000" max="2100"></label>
                </div>
                @error('annee') <span class="error">{{ $message }}</span> @enderror

                <label class="champ-fichier">Remplacer le sujet (PDF)
                    <input type="file" name="sujet" accept="application/pdf">
                </label>
                @error('sujet') <span class="error">{{ $message }}</span> @enderror

                <label class="champ-fichier">
                    {{ $annale->correction_chemin ? 'Remplacer la correction (PDF)' : 'Ajouter la correction (PDF)' }}
                    <input type="file" name="correction" accept="application/pdf">
                </label>
                @error('correction') <span class="error">{{ $message }}</span> @enderror

                <button type="submit">Enregistrer</button>
            </form>
        </details>

        <form method="POST" action="{{ route('annales.destroy', $annale) }}"
              onsubmit="return confirm('Supprimer cette annale, ses PDF et ses tentatives ?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="danger">Supprimer l'annale</button>
        </form>

        <p class="feuille-pied">
            <a href="{{ route('annales.index') }}">← Toutes les annales</a>
        </p>
    </article>
@endsection