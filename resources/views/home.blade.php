@php
    // Icônes par métier (clé = slug). Aucune colonne supplémentaire nécessaire.
    $icones = [
        'plombier' => '🚰',
        'macon' => '🧱',
        'menuisier' => '🪚',
        'peintre' => '🎨',
        'mecanicien' => '🔧',
        'femme-de-menage' => '🧹',
        'charpentier' => '🏗️',
        'jardinier' => '🌿',
        'staffeur' => '🏛️',
        'electricien' => '💡',
        'informaticien' => '💻',
        'vulcanisateur' => '🛞',
    ];
@endphp

<x-public-layout title="Trouvez un professionnel près de chez vous">

    {{-- ============ Bandeau principal + recherche ============ --}}
    <section class="bg-gradient-to-br from-orange-500 to-orange-700 text-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 text-center">
            <h1 class="text-3xl sm:text-5xl font-bold leading-tight">
                Le bon professionnel,<br class="hidden sm:block"> près de chez vous
            </h1>
            <p class="mt-4 text-base sm:text-lg text-orange-100">
                Plombier, électricien, maçon, mécanicien… Trouvez et contactez directement des artisans à Abidjan.
            </p>

            <form action="{{ route('recherche') }}" method="GET"
                  class="mt-8 bg-white rounded-2xl shadow-xl p-4 sm:p-5 text-left grid gap-3 sm:grid-cols-3">

                <div>
                    <label for="metier" class="block text-xs font-semibold text-gray-500 mb-1">Métier</label>
                    <select id="metier" name="metier"
                            class="w-full rounded-lg border-gray-300 text-gray-800 focus:border-orange-500 focus:ring-orange-500">
                        <option value="">Tous les métiers</option>
                        @foreach ($metiers as $metier)
                            <option value="{{ $metier->slug }}">{{ $metier->nom }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="commune" class="block text-xs font-semibold text-gray-500 mb-1">Commune</label>
                    <select id="commune" name="commune"
                            class="w-full rounded-lg border-gray-300 text-gray-800 focus:border-orange-500 focus:ring-orange-500">
                        <option value="">Toutes les communes</option>
                        @foreach ($communes as $commune)
                            <option value="{{ $commune->slug }}">{{ $commune->nom }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end">
                    <button type="submit"
                            class="w-full px-5 py-2.5 rounded-lg bg-orange-600 text-white font-semibold hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2">
                        Rechercher
                    </button>
                </div>
            </form>
        </div>
    </section>

    {{-- ============ Chiffres clés ============ --}}
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6 relative z-10">
        <div class="bg-white rounded-xl shadow-md grid grid-cols-3 divide-x divide-gray-100 text-center py-4">
            <div>
                <p class="text-2xl font-bold text-orange-600">{{ $stats['professionnels'] }}</p>
                <p class="text-xs sm:text-sm text-gray-500">Professionnels</p>
            </div>
            <div>
                <p class="text-2xl font-bold text-orange-600">{{ $stats['metiers'] }}</p>
                <p class="text-xs sm:text-sm text-gray-500">Métiers</p>
            </div>
            <div>
                <p class="text-2xl font-bold text-orange-600">{{ $stats['communes'] }}</p>
                <p class="text-xs sm:text-sm text-gray-500">Communes</p>
            </div>
        </div>
    </section>

    {{-- ============ Métiers ============ --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14">
        <h2 class="text-2xl font-bold text-gray-900 text-center">Quel service recherchez-vous ?</h2>
        <p class="mt-2 text-center text-gray-500">Choisissez un métier pour voir les professionnels disponibles.</p>

        <div class="mt-8 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach ($metiers as $metier)
                <a href="{{ route('recherche', ['metier' => $metier->slug]) }}"
                   class="group bg-white rounded-xl border border-gray-200 p-5 text-center hover:border-orange-400 hover:shadow-md transition">
                    <div class="text-4xl">{{ $icones[$metier->slug] ?? '🧰' }}</div>
                    <p class="mt-3 font-semibold text-gray-800 group-hover:text-orange-600">{{ $metier->nom }}</p>
                    <p class="mt-1 text-xs text-gray-500">
                        {{ $metier->pros_count }} {{ $metier->pros_count > 1 ? 'professionnels' : 'professionnel' }}
                    </p>
                </a>
            @endforeach
        </div>
    </section>

    {{-- ============ Comment ça marche ============ --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
        <h2 class="text-2xl font-bold text-gray-900 text-center">Comment ça marche ?</h2>

        <div class="mt-8 grid gap-6 sm:grid-cols-3">
            <div class="bg-white rounded-xl border border-gray-200 p-6 text-center">
                <div class="mx-auto w-12 h-12 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center text-xl font-bold">1</div>
                <h3 class="mt-4 font-semibold text-gray-900">Choisissez un métier</h3>
                <p class="mt-2 text-sm text-gray-500">Indiquez le service dont vous avez besoin et votre commune.</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-6 text-center">
                <div class="mx-auto w-12 h-12 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center text-xl font-bold">2</div>
                <h3 class="mt-4 font-semibold text-gray-900">Comparez les profils</h3>
                <p class="mt-2 text-sm text-gray-500">Consultez les services, les photos et les avis des clients.</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-6 text-center">
                <div class="mx-auto w-12 h-12 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center text-xl font-bold">3</div>
                <h3 class="mt-4 font-semibold text-gray-900">Contactez directement</h3>
                <p class="mt-2 text-sm text-gray-500">Appelez, écrivez ou demandez un rendez-vous en un clic.</p>
            </div>
        </div>
    </section>

    {{-- ============ Appel aux professionnels ============ --}}
    @guest
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
            <div class="rounded-2xl bg-gray-900 text-white p-8 sm:p-12 text-center">
                <h2 class="text-2xl sm:text-3xl font-bold">Vous êtes un professionnel ?</h2>
                <p class="mt-3 text-gray-300">
                    Présentez votre activité, recevez des demandes de clients autour de vous et développez votre clientèle.
                </p>
                <a href="{{ route('pro.register') }}"
                   class="mt-6 inline-block px-6 py-3 rounded-lg bg-orange-600 font-semibold hover:bg-orange-700">
                    Rejoindre {{ config('app.name') }}
                </a>
            </div>
        </section>
    @endguest

</x-public-layout>