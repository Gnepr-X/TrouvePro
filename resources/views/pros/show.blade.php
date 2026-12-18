@php
    $initiales = \Illuminate\Support\Str::of($pro->nom_commercial)->substr(0, 2)->upper();
    $note = $pro->note_moyenne ? round($pro->note_moyenne, 1) : null;

    $messageWhatsapp = 'Bonjour, je vous contacte depuis '.config('app.name')
        .' au sujet de vos services ('.mb_strtolower($pro->metier->nom).').';

    $lienAppel = $pro->lienAppel();
    $lienWhatsapp = $pro->lienWhatsapp($messageWhatsapp);
    $lienSms = $pro->lienSms();

    $totalAvis = (int) $pro->avis_count;
@endphp

<x-public-layout :title="$pro->nom_commercial.' - '.$pro->metier->nom.' à '.$pro->commune->nom">

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 pb-28 lg:pb-10">

        {{-- Fil d'Ariane --}}
        <nav class="text-sm text-gray-500 mb-4">
            <a href="{{ route('home') }}" class="hover:text-orange-600">Accueil</a>
            <span class="mx-1">/</span>
            <a href="{{ route('recherche', ['metier' => $pro->metier->slug]) }}" class="hover:text-orange-600">{{ $pro->metier->nom }}</a>
            <span class="mx-1">/</span>
            <span class="text-gray-700">{{ $pro->nom_commercial }}</span>
        </nav>

        @if ($errors->hasAny(['note', 'commentaire']))
            <div class="mb-4 p-4 rounded-lg bg-red-50 text-red-800 border border-red-200 text-sm">
                Votre avis contient des erreurs. Veuillez les corriger (voir le formulaire dans la section « Avis des clients »).
            </div>
        @elseif ($errors->any())
            <div class="mb-4 p-4 rounded-lg bg-red-50 text-red-800 border border-red-200 text-sm">
                Le formulaire de rendez-vous contient des erreurs. Veuillez les corriger (voir en bas de la fiche).
            </div>
        @endif

        <div class="grid gap-6 lg:grid-cols-3">

            {{-- ================= Colonne principale ================= --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- En-tête --}}
                <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex flex-col sm:flex-row gap-5">

                        @if ($pro->photo_profil)
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($pro->photo_profil) }}"
                                 alt="{{ $pro->nom_commercial }}"
                                 class="w-24 h-24 rounded-full object-cover shrink-0">
                        @else
                            <div class="w-24 h-24 rounded-full bg-orange-100 text-orange-600 font-bold text-3xl flex items-center justify-center shrink-0">
                                {{ $initiales }}
                            </div>
                        @endif

                        <div class="min-w-0 flex-1">
                            <h1 class="text-2xl font-bold text-gray-900">{{ $pro->nom_commercial }}</h1>
                            <p class="mt-1 text-orange-600 font-semibold">{{ $pro->metier->nom }}</p>
                            <p class="mt-1 text-sm text-gray-500">
                                📍 {{ $pro->commune->nom }}@if ($pro->adresse), {{ $pro->adresse }}@endif
                            </p>

                            <div class="mt-3 flex flex-wrap items-center gap-2 text-sm">
                                @if ($note)
                                    <span class="text-yellow-500 text-base">
                                        @for ($i = 1; $i <= 5; $i++){{ $i <= round($note) ? '★' : '☆' }}@endfor
                                    </span>
                                    <span class="font-semibold text-gray-800">{{ number_format($note, 1, ',', '') }}</span>
                                    <a href="#avis" class="text-gray-400 hover:text-orange-600">({{ $totalAvis }} avis)</a>
                                @else
                                    <span class="text-gray-400">Pas encore d'avis</span>
                                @endif
                            </div>

                            <div class="mt-3 flex flex-wrap gap-2 text-xs">
                                @if ($pro->disponible)
                                    <span class="px-2 py-1 rounded-full bg-green-100 text-green-700 font-medium">Disponible</span>
                                @else
                                    <span class="px-2 py-1 rounded-full bg-gray-100 text-gray-500 font-medium">Indisponible actuellement</span>
                                @endif
                                @if ($pro->annees_experience)
                                    <span class="px-2 py-1 rounded-full bg-gray-100 text-gray-600">
                                        {{ $pro->annees_experience }} {{ $pro->annees_experience > 1 ? 'ans' : 'an' }} d'expérience
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Boutons de contact (ordinateur / tablette) --}}
                    <div class="mt-6 hidden lg:flex flex-wrap gap-3">
                        @if ($lienAppel)
                            <a href="{{ $lienAppel }}"
                               class="px-5 py-2.5 rounded-lg bg-orange-600 text-white font-semibold hover:bg-orange-700">
                                📞 Appeler
                            </a>
                        @endif
                        @if ($lienWhatsapp)
                            <a href="{{ $lienWhatsapp }}" target="_blank" rel="noopener"
                               class="px-5 py-2.5 rounded-lg bg-green-600 text-white font-semibold hover:bg-green-700">
                                💬 WhatsApp
                            </a>
                        @endif
                        @if ($lienSms)
                            <a href="{{ $lienSms }}"
                               class="px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700 font-semibold hover:bg-gray-50">
                                ✉️ SMS
                            </a>
                        @endif
                        <a href="#rendez-vous"
                           class="px-5 py-2.5 rounded-lg border border-orange-300 text-orange-700 font-semibold hover:bg-orange-50">
                            📅 Prendre rendez-vous
                        </a>
                    </div>
                </section>

                {{-- À propos --}}
                @if ($pro->description)
                    <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                        <h2 class="text-lg font-semibold text-gray-900">À propos</h2>
                        <p class="mt-3 text-gray-600 whitespace-pre-line">{{ $pro->description }}</p>
                    </section>
                @endif

                {{-- Services --}}
                @if ($pro->services->count())
                    <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                        <h2 class="text-lg font-semibold text-gray-900">Services proposés</h2>
                        <ul class="mt-4 divide-y divide-gray-100">
                            @foreach ($pro->services as $service)
                                <li class="py-3 flex items-start justify-between gap-4">
                                    <div>
                                        <p class="font-medium text-gray-800">{{ $service->titre }}</p>
                                        @if ($service->description)
                                            <p class="text-sm text-gray-500">{{ $service->description }}</p>
                                        @endif
                                    </div>
                                    @if ($service->prix_indicatif)
                                        <p class="text-sm font-semibold text-orange-600 whitespace-nowrap">
                                            {{ number_format($service->prix_indicatif, 0, ',', ' ') }} FCFA
                                        </p>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                        <p class="mt-3 text-xs text-gray-400">Les prix sont indicatifs. Un devis précis est établi après échange avec le professionnel.</p>
                    </section>
                @endif

                {{-- Zones d'intervention --}}
                <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-gray-900">Zones d'intervention</h2>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <span class="px-3 py-1 rounded-full bg-orange-100 text-orange-700 text-sm font-medium">
                            {{ $pro->commune->nom }}
                        </span>
                        @foreach ($pro->zones->where('id', '!=', $pro->commune_id) as $zone)
                            <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-sm">{{ $zone->nom }}</span>
                        @endforeach
                    </div>
                </section>

                {{-- Galerie --}}
                @if ($pro->photos->count())
                    <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                        <h2 class="text-lg font-semibold text-gray-900">Réalisations</h2>
                        <div class="mt-4 grid grid-cols-2 sm:grid-cols-3 gap-3">
                            @foreach ($pro->photos as $photo)
                                @php $url = \Illuminate\Support\Facades\Storage::disk('public')->url($photo->chemin); @endphp
                                <a href="{{ $url }}" target="_blank" rel="noopener" class="block group">
                                    <img src="{{ $url }}" alt="{{ $photo->legende ?? $pro->nom_commercial }}"
                                         class="w-full h-32 sm:h-40 object-cover rounded-lg group-hover:opacity-90" loading="lazy">
                                    @if ($photo->legende)
                                        <p class="mt-1 text-xs text-gray-500 truncate">{{ $photo->legende }}</p>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- ================= Avis ================= --}}
                <section id="avis" class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 scroll-mt-20">
                    <h2 class="text-lg font-semibold text-gray-900">
                        Avis des clients
                        @if ($totalAvis)
                            <span class="text-gray-400 font-normal">({{ $totalAvis }})</span>
                        @endif
                    </h2>

                    {{-- Synthèse + répartition --}}
                    @if ($totalAvis)
                        <div class="mt-4 flex flex-col sm:flex-row sm:items-center gap-6">
                            <div class="text-center sm:text-left">
                                <p class="text-4xl font-bold text-gray-900">{{ number_format($note, 1, ',', '') }}</p>
                                <p class="text-yellow-500 text-lg">
                                    @for ($i = 1; $i <= 5; $i++){{ $i <= round($note) ? '★' : '☆' }}@endfor
                                </p>
                                <p class="text-xs text-gray-400">{{ $totalAvis }} avis</p>
                            </div>

                            <div class="flex-1 space-y-1">
                                @foreach ([5, 4, 3, 2, 1] as $n)
                                    @php
                                        $nb = (int) ($repartition[$n] ?? 0);
                                        $pct = $totalAvis ? round($nb / $totalAvis * 100) : 0;
                                    @endphp
                                    <div class="flex items-center gap-2 text-xs text-gray-500">
                                        <span class="w-6 text-right">{{ $n }} ★</span>
                                        <div class="flex-1 h-2 bg-gray-100 rounded-full overflow-hidden">
                                            <div class="h-2 bg-yellow-400 rounded-full" style="width: {{ $pct }}%"></div>
                                        </div>
                                        <span class="w-6">{{ $nb }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Formulaire d'avis --}}
                    <div id="donner-avis" class="mt-6 p-4 rounded-lg bg-gray-50 border border-gray-200 scroll-mt-20">
                        @guest
                            <p class="text-sm text-gray-700 font-medium">Vous avez fait appel à ce professionnel ?</p>
                            <p class="text-sm text-gray-500 mt-1">Connectez-vous pour donner votre avis et aider les autres clients.</p>
                            <div class="mt-3 flex flex-wrap gap-3">
                                <a href="{{ route('pros.avis.redirection', $pro->slug) }}"
                                   class="px-4 py-2 rounded-lg bg-orange-600 text-white text-sm font-semibold hover:bg-orange-700">
                                    Se connecter pour donner mon avis
                                </a>
                                <a href="{{ route('register') }}"
                                   class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 text-sm font-semibold hover:bg-white">
                                    Créer un compte client
                                </a>
                            </div>
                        @else
                            @if (auth()->user()->estClient())

                                @if ($monAvis && ! $monAvis->approuve)
                                    <p class="text-sm text-red-700">
                                        Votre avis a été masqué par la modération. Il ne peut plus être modifié ni supprimé.
                                    </p>
                                @else
                                    <p class="text-sm font-medium text-gray-700">
                                        {{ $monAvis ? 'Modifier mon avis' : 'Donner mon avis' }}
                                    </p>

                                    <form action="{{ route('pros.avis.store', $pro->slug) }}" method="POST" class="mt-3 space-y-3">
                                        @csrf

                                        @php $noteChoisie = (int) old('note', $monAvis?->note); @endphp

                                        <div class="relative">
                                            <div class="rating" role="radiogroup" aria-label="Note de 1 à 5 étoiles">
                                                @foreach ([5, 4, 3, 2, 1] as $n)
                                                    <input type="radio" id="note-{{ $n }}" name="note" value="{{ $n }}"
                                                           @checked($noteChoisie === $n) required>
                                                    <label for="note-{{ $n }}" title="{{ $n }} étoile{{ $n > 1 ? 's' : '' }}">★</label>
                                                @endforeach
                                            </div>
                                            @error('note') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                                        </div>

                                        <div>
                                            <label for="commentaire" class="block text-sm font-medium text-gray-700">Votre commentaire (facultatif)</label>
                                            <textarea id="commentaire" name="commentaire" rows="3" maxlength="1000"
                                                      placeholder="Décrivez votre expérience : qualité du travail, ponctualité, prix..."
                                                      class="mt-1 w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">{{ old('commentaire', $monAvis?->commentaire) }}</textarea>
                                            @error('commentaire') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                        </div>

                                        <div class="flex flex-wrap items-center gap-3">
                                            <button type="submit"
                                                    class="px-5 py-2 rounded-lg bg-orange-600 text-white text-sm font-semibold hover:bg-orange-700">
                                                {{ $monAvis ? 'Mettre à jour mon avis' : 'Publier mon avis' }}
                                            </button>
                                        </div>
                                    </form>

                                    @if ($monAvis)
                                        <form action="{{ route('pros.avis.destroy', $pro->slug) }}" method="POST"
                                              onsubmit="return confirm('Supprimer votre avis ?');" class="mt-2">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-sm text-red-600 hover:underline">Supprimer mon avis</button>
                                        </form>
                                    @endif
                                @endif

                            @else
                                <p class="text-sm text-gray-500">
                                    Seuls les comptes clients peuvent laisser un avis.
                                </p>
                            @endif
                        @endguest
                    </div>

                    {{-- Liste des avis --}}
                    @forelse ($avis as $a)
                        @php
                            $parties = explode(' ', trim($a->user->name));
                            $nomAffiche = $parties[0].(count($parties) > 1
                                ? ' '.mb_strtoupper(mb_substr(end($parties), 0, 1)).'.'
                                : '');
                        @endphp
                        <div class="mt-5 pb-4 border-b border-gray-100 last:border-0">
                            <div class="flex items-center justify-between gap-3">
                                <p class="font-medium text-gray-800">{{ $nomAffiche }}</p>
                                <p class="text-xs text-gray-400">{{ $a->created_at->format('d/m/Y') }}</p>
                            </div>
                            <p class="text-yellow-500 text-sm">
                                @for ($i = 1; $i <= 5; $i++){{ $i <= $a->note ? '★' : '☆' }}@endfor
                            </p>
                            @if ($a->commentaire)
                                <p class="mt-1 text-sm text-gray-600 whitespace-pre-line">{{ $a->commentaire }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="mt-5 text-sm text-gray-400">Aucun avis pour le moment. Soyez le premier à donner le vôtre !</p>
                    @endforelse

                    @if ($avis->hasPages())
                        <div class="mt-4">
                            {{ $avis->links() }}
                        </div>
                    @endif
                </section>
            </div>

            {{-- ================= Colonne latérale ================= --}}
            <aside class="space-y-6">

                {{-- Coordonnées --}}
                <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-gray-900">Coordonnées</h2>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div>
                            <dt class="text-gray-400">Téléphone</dt>
                            <dd class="font-medium text-gray-800">{{ $pro->telephone }}</dd>
                        </div>
                        @if ($pro->whatsapp)
                            <div>
                                <dt class="text-gray-400">WhatsApp</dt>
                                <dd class="font-medium text-gray-800">{{ $pro->whatsapp }}</dd>
                            </div>
                        @endif
                        @if ($pro->email_contact)
                            <div>
                                <dt class="text-gray-400">E-mail</dt>
                                <dd class="font-medium text-gray-800 break-all">
                                    <a href="mailto:{{ $pro->email_contact }}" class="hover:text-orange-600">{{ $pro->email_contact }}</a>
                                </dd>
                            </div>
                        @endif
                        @if ($pro->adresse)
                            <div>
                                <dt class="text-gray-400">Adresse</dt>
                                <dd class="font-medium text-gray-800">{{ $pro->adresse }}, {{ $pro->commune->nom }}</dd>
                            </div>
                        @endif
                    </dl>
                </section>

                {{-- Demande de rendez-vous --}}
                <section id="rendez-vous" class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 scroll-mt-20">
                    <h2 class="text-lg font-semibold text-gray-900">Prendre rendez-vous</h2>
                    <p class="mt-1 text-sm text-gray-500">Le professionnel vous contactera pour confirmer.</p>

                    <form action="{{ route('pros.rendez-vous', $pro->slug) }}" method="POST" class="mt-4 space-y-4">
                        @csrf

                        <div>
                            <label for="nom_client" class="block text-sm font-medium text-gray-700">Votre nom</label>
                            <input type="text" id="nom_client" name="nom_client"
                                   value="{{ old('nom_client', auth()->user()?->name) }}" required maxlength="100"
                                   class="mt-1 w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                            @error('nom_client') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="telephone_client" class="block text-sm font-medium text-gray-700">Votre téléphone</label>
                            <input type="tel" id="telephone_client" name="telephone_client"
                                   value="{{ old('telephone_client', auth()->user()?->phone) }}" required maxlength="20"
                                   placeholder="07 00 00 00 00"
                                   class="mt-1 w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                            @error('telephone_client') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="date_souhaitee" class="block text-sm font-medium text-gray-700">Date et heure souhaitées</label>
                            <input type="datetime-local" id="date_souhaitee" name="date_souhaitee"
                                   value="{{ old('date_souhaitee') }}" required
                                   min="{{ now()->format('Y-m-d\TH:i') }}"
                                   class="mt-1 w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                            @error('date_souhaitee') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700">Message (facultatif)</label>
                            <textarea id="message" name="message" rows="3" maxlength="1000"
                                      placeholder="Décrivez brièvement votre besoin..."
                                      class="mt-1 w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">{{ old('message') }}</textarea>
                            @error('message') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <button type="submit"
                                class="w-full px-5 py-2.5 rounded-lg bg-orange-600 text-white font-semibold hover:bg-orange-700">
                            Envoyer la demande
                        </button>
                    </form>
                </section>
            </aside>
        </div>
    </div>

    {{-- Barre de contact fixe (téléphone) --}}
    <div class="lg:hidden fixed bottom-0 inset-x-0 z-30 bg-white border-t border-gray-200 p-3 flex gap-2">
        @if ($lienAppel)
            <a href="{{ $lienAppel }}"
               class="flex-1 text-center px-3 py-2.5 rounded-lg bg-orange-600 text-white text-sm font-semibold">
                📞 Appeler
            </a>
        @endif
        @if ($lienWhatsapp)
            <a href="{{ $lienWhatsapp }}" target="_blank" rel="noopener"
               class="flex-1 text-center px-3 py-2.5 rounded-lg bg-green-600 text-white text-sm font-semibold">
                💬 WhatsApp
            </a>
        @endif
        <a href="#rendez-vous"
           class="flex-1 text-center px-3 py-2.5 rounded-lg border border-orange-300 text-orange-700 text-sm font-semibold">
            📅 RDV
        </a>
    </div>

</x-public-layout>