@extends('template')

@section('breadcrumb')
    Ressources pour le BTS › Tableau de bord
@endsection

@section('content')
    <h1>Tableau de bord</h1>

    <div class="stats">
        <div class="stat stat-a_reviser">
            <strong>{{ $compteurs['a_reviser'] ?? 0 }}</strong>
            <span>à réviser</span>
        </div>
        <div class="stat stat-en_cours">
            <strong>{{ $compteurs['en_cours'] ?? 0 }}</strong>
            <span>en cours</span>
        </div>
        <div class="stat stat-maitrisee">
            <strong>{{ $compteurs['maitrisee'] ?? 0 }}</strong>
            <span>maîtrisées</span>
        </div>
    </div>

    <h2>Progression par matière</h2>
    @forelse ($matieres as $matiere)
        @php
            $total = $matiere->fiches_count;
            $pctMaitrisees = $total ? round($matiere->maitrisees_count / $total * 100) : 0;
            $pctEnCours = $total ? round($matiere->en_cours_count / $total * 100) : 0;
        @endphp
        <div class="carte">
            <div class="carte-tete">
                <span>
                    <span class="pastille" style="background: {{ $matiere->couleur }}"></span>
                    <a href="{{ route('matieres.fiches.index', $matiere) }}">{{ $matiere->nom }}</a>
                    @if ($matiere->echeance)
                        <small class="echeance">{{ $matiere->echeance }}</small>
                    @endif
                </span>
                <small>{{ $matiere->maitrisees_count }} / {{ $total }} maîtrisées</small>
            </div>
            <div class="barre">
                @if ($matiere->annales_count > 0)
                    <p class="carte-annales">
                        Annales : {{ $matiere->annales_faites_count }}/{{ $matiere->annales_count }} faites
                        @if ($matiere->note_moyenne !== null)
                            · note moyenne {{ number_format($matiere->note_moyenne, 1, ',', ' ') }}/20
                        @endif
                        @if ($matiere->confiance_moyenne !== null)
                            · confiance {{ number_format($matiere->confiance_moyenne, 1, ',', ' ') }}/5
                        @endif
                    </p>
                @endif
                <div class="barre-maitrisee" style="width: {{ $pctMaitrisees }}%; background: {{ $matiere->couleur }}"></div>
                <div class="barre-en_cours" style="width: {{ $pctEnCours }}%"></div>
            </div>
        </div>
    @empty
        <p>Aucune matière pour l'instant. <a href="{{ route('matieres.index') }}">Crées-en une</a>.</p>
    @endforelse

    <div class="deux-colonnes">
        <div>
            <h2>À revoir en priorité</h2>
            <ul>
                @forelse ($aReviser as $fiche)
                    <li>
                        <a href="{{ route('lecture.show', $fiche) }}">{{ $fiche->titre }}</a>
                        <small>{{ $fiche->matiere->nom }}</small>
                    </li>
                @empty
                    <li>Rien à revoir, bravo !</li>
                @endforelse
            </ul>
        </div>

        <div>
            <h2>Dernières révisions</h2>
            <ul>
                @forelse ($recentes as $fiche)
                    <li>
                        <a href="{{ route('lecture.show', $fiche) }}">{{ $fiche->titre }}</a>
                        <small>{{ $fiche->derniere_revision_at->format('d/m') }}</small>
                    </li>
                @empty
                    <li>Aucune révision pour l'instant.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <h2>Annales</h2>

    <div class="stats">
        <div class="stat stat-a_reviser">
            <strong>{{ $annalesTotal - $annalesFaites }}</strong>
            <span>à faire</span>
        </div>
        <div class="stat stat-maitrisee">
            <strong>{{ $annalesFaites }}</strong>
            <span>faites</span>
        </div>
        <div class="stat stat-neutre">
            <strong>{{ $nbTentatives }}</strong>
            <span>tentatives</span>
        </div>
    </div>

    <div class="deux-colonnes">
        <div>
            <h2>Annales à faire</h2>
            <ul>
                @forelse ($annalesAFaire as $annale)
                    <li>
                        <a href="{{ route('annales.show', $annale) }}">{{ $annale->titre }}</a>
                        <span
                            class="badge badge-{{ $annale->statut }}">{{ \App\Models\Annale::STATUTS[$annale->statut] }}</span>
                        <small>{{ $annale->matiere->nom }}</small>
                    </li>
                @empty
                    <li>Aucune annale en attente.</li>
                @endforelse
            </ul>
        </div>

        <div>
            <h2>Dernières tentatives</h2>
            <ul>
                @forelse ($tentatives as $tentative)
                    <li>
                        <a href="{{ route('annales.show', $tentative->annale) }}">{{ $tentative->annale->titre }}</a>
                        @if ($tentative->note !== null)
                            <span class="badge badge-confiance">{{ $tentative->note }}/20</span>
                        @endif
                        <small>{{ $tentative->realisee_le->format('d/m') }}</small>
                    </li>
                @empty
                    <li>Aucune tentative pour l'instant.</li>
                @endforelse
            </ul>
        </div>
    </div>
@endsection