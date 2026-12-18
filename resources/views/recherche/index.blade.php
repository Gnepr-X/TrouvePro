<x-public-layout title="Rechercher un professionnel">

    {{-- ============ Filtres ============ --}}
    <section class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <form id="form-recherche" action="{{ route('recherche') }}" method="GET" class="grid gap-3 sm:grid-cols-4">

                {{-- Position GPS (remplie par le bouton « Près de moi ») --}}
                <input type="hidden" name="lat" id="lat" value="{{ $modeTri === 'gps' ? $lat : '' }}">
                <input type="hidden" name="lng" id="lng" value="{{ $modeTri === 'gps' ? $lng : '' }}">

                <div>
                    <label for="metier" class="block text-xs font-semibold text-gray-500 mb-1">Métier</label>
                    <select id="metier" name="metier"
                            class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                        <option value="">Tous les métiers</option>
                        @foreach ($metiers as $metier)
                            <option value="{{ $metier->slug }}" @selected($metierSelectionne?->id === $metier->id)>
                                {{ $metier->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="commune" class="block text-xs font-semibold text-gray-500 mb-1">Commune</label>
                    <select id="commune" name="commune"
                            class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                        <option value="">Toutes les communes</option>
                        @foreach ($communes as $commune)
                            <option value="{{ $commune->slug }}" @selected($communeSelectionnee?->id === $commune->id)>
                                {{ $commune->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end">
                    <button type="submit"
                            class="w-full px-5 py-2.5 rounded-lg bg-orange-600 text-white font-semibold hover:bg-orange-700">
                        Rechercher
                    </button>
                </div>

                <div class="flex items-end">
                    <a href="{{ route('recherche') }}"
                       class="w-full text-center px-5 py-2.5 rounded-lg border border-gray-300 text-gray-600 font-medium hover:bg-gray-50">
                        Réinitialiser
                    </a>
                </div>
            </form>

            {{-- Bouton de géolocalisation --}}
            <div class="mt-4 flex flex-wrap items-center gap-3">
                <button type="button" id="btn-localiser"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-orange-300 bg-orange-50 text-orange-700 text-sm font-semibold hover:bg-orange-100">
                    <span>📍</span>
                    <span id="btn-localiser-texte">Près de moi</span>
                </button>

                @if ($modeTri === 'gps')
                    <a href="{{ route('recherche', array_filter([
                            'metier' => $metierSelectionne?->slug,
                            'commune' => $communeSelectionnee?->slug,
                        ])) }}"
                       class="text-sm text-gray-500 hover:text-gray-700 underline">
                        Désactiver ma position
                    </a>
                @endif

                <p id="geo-message" class="text-sm text-red-600 hidden"></p>
            </div>
        </div>
    </section>

    {{-- ============ Résultats ============ --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="mb-6">
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
                @if ($metierSelectionne)
                    {{ $metierSelectionne->nom }}
                @else
                    Tous les professionnels
                @endif
                @if ($communeSelectionnee)
                    <span class="text-gray-500 font-normal">à {{ $communeSelectionnee->nom }}</span>
                @endif
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                {{ $professionnels->total() }}
                {{ $professionnels->total() > 1 ? 'professionnels trouvés' : 'professionnel trouvé' }}

                @if ($modeTri === 'gps')
                    · triés du plus proche au plus éloigné de <strong>votre position</strong>
                @elseif ($modeTri === 'commune')
                    · triés par distance depuis le centre de <strong>{{ $communeSelectionnee->nom }}</strong>
                @endif
            </p>
        </div>

        @if ($professionnels->count())
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($professionnels as $pro)
                    <x-pro-card :pro="$pro" />
                @endforeach
            </div>

            <div class="mt-8">
                {{ $professionnels->links() }}
            </div>
        @else
            <div class="bg-white rounded-xl border border-dashed border-gray-300 p-10 text-center">
                <p class="text-4xl">🔍</p>
                <h2 class="mt-3 text-lg font-semibold text-gray-800">Aucun professionnel trouvé</h2>
                <p class="mt-2 text-sm text-gray-500">
                    Essayez un autre métier, une autre commune, ou élargissez votre recherche.
                </p>
                <a href="{{ route('recherche') }}"
                   class="mt-5 inline-block px-5 py-2.5 rounded-lg bg-orange-600 text-white font-semibold hover:bg-orange-700">
                    Voir tous les professionnels
                </a>
            </div>
        @endif
    </section>

    {{-- ============ Script de géolocalisation ============ --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var bouton = document.getElementById('btn-localiser');
            var texte = document.getElementById('btn-localiser-texte');
            var message = document.getElementById('geo-message');
            var formulaire = document.getElementById('form-recherche');
            var champLat = document.getElementById('lat');
            var champLng = document.getElementById('lng');

            function afficherErreur(texteErreur) {
                message.textContent = texteErreur;
                message.classList.remove('hidden');
                texte.textContent = 'Près de moi';
                bouton.disabled = false;
            }

            bouton.addEventListener('click', function () {
                message.classList.add('hidden');

                if (!navigator.geolocation) {
                    afficherErreur("La géolocalisation n'est pas disponible sur cet appareil.");
                    return;
                }

                if (window.isSecureContext === false) {
                    afficherErreur("La géolocalisation nécessite une connexion sécurisée (HTTPS).");
                    return;
                }

                bouton.disabled = true;
                texte.textContent = 'Localisation en cours...';

                navigator.geolocation.getCurrentPosition(
                    function (position) {
                        champLat.value = position.coords.latitude.toFixed(7);
                        champLng.value = position.coords.longitude.toFixed(7);
                        formulaire.submit();
                    },
                    function (erreur) {
                        if (erreur.code === 1) {
                            afficherErreur("Localisation refusée. Choisissez plutôt votre commune dans la liste.");
                        } else if (erreur.code === 2) {
                            afficherErreur("Position introuvable. Choisissez votre commune dans la liste.");
                        } else {
                            afficherErreur("Délai dépassé. Réessayez ou choisissez votre commune.");
                        }
                    },
                    { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 }
                );
            });
        });
    </script>

</x-public-layout>