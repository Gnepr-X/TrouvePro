@php
    $statuts = [
        'en_attente' => ['classe' => 'bg-yellow-50 text-yellow-800 border-yellow-200', 'texte' => "Votre profil est en attente de validation par l'administrateur."],
        'valide' => ['classe' => 'bg-green-50 text-green-800 border-green-200', 'texte' => "Votre profil a été validé par l'administrateur."],
        'suspendu' => ['classe' => 'bg-red-50 text-red-800 border-red-200', 'texte' => "Votre profil est suspendu. Contactez l'administration."],
        'refuse' => ['classe' => 'bg-red-50 text-red-800 border-red-200', 'texte' => "Votre profil a été refusé. Contactez l'administration."],
    ];
    $statut = $statuts[$pro->statut] ?? $statuts['en_attente'];
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Espace professionnel</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <x-pro-menu />

            <div>
                <h1 class="text-2xl font-bold text-gray-900">Bonjour {{ auth()->user()->name }} 👋</h1>
                <p class="text-gray-500">{{ $pro->nom_commercial }} · {{ $pro->metier->nom }} · {{ $pro->commune->nom }}</p>
            </div>

            {{-- Statut du profil --}}
            <div class="p-4 rounded-lg border text-sm {{ $statut['classe'] }}">
                {{ $statut['texte'] }}
            </div>

            <div class="grid gap-6 md:grid-cols-2">

                {{-- Visibilité --}}
                <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <h2 class="font-semibold text-gray-900">Visibilité de votre profil</h2>

                    @if ($visible)
                        <p class="mt-3 text-sm text-green-700">✅ Votre profil est visible par les visiteurs.</p>
                        <a href="{{ route('pros.show', $pro->slug) }}" target="_blank"
                           class="mt-3 inline-block text-sm text-orange-600 hover:underline">
                            Voir ma fiche publique →
                        </a>
                    @else
                        <p class="mt-3 text-sm text-gray-600">Votre profil n'est pas encore visible. Il manque :</p>
                        <ul class="mt-2 text-sm space-y-1">
                            <li>{{ $pro->estValide() ? '✅' : '⏳' }} La validation par l'administrateur</li>
                            <li>{{ $abonnement ? '✅' : '❌' }} Un abonnement actif</li>
                        </ul>
                    @endif
                </section>

                {{-- Abonnement --}}
                <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <h2 class="font-semibold text-gray-900">Abonnement</h2>

                    @if ($abonnement)
                        <p class="mt-3 text-sm text-gray-700">
                            <span class="font-medium text-green-700">Actif</span>
                            jusqu'au <strong>{{ $abonnement->fin_le->format('d/m/Y') }}</strong>
                        </p>
                        <p class="text-sm text-gray-500">{{ $abonnement->joursRestants() }} jour(s) restant(s)</p>
                        <a href="{{ route('pro.abonnement.index') }}" class="mt-3 inline-block text-sm text-orange-600 hover:underline">
                            Renouveler →
                        </a>
                    @else
                        <p class="mt-3 text-sm text-gray-600">Aucun abonnement actif.</p>
                        <a href="{{ route('pro.abonnement.index') }}"
                           class="mt-3 inline-block px-4 py-2 rounded-lg bg-sky-500 text-white text-sm font-semibold hover:bg-sky-600">
                            Souscrire un abonnement
                        </a>
                    @endif
                </section>
            </div>

            {{-- Statistiques --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white rounded-xl border border-gray-200 p-5 text-center">
                    <p class="text-2xl font-bold text-orange-600">{{ $stats['rdv_en_attente'] }}</p>
                    <p class="text-xs text-gray-500">RDV en attente</p>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 p-5 text-center">
                    <p class="text-2xl font-bold text-orange-600">{{ $stats['services'] }}</p>
                    <p class="text-xs text-gray-500">Services</p>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 p-5 text-center">
                    <p class="text-2xl font-bold text-orange-600">{{ $stats['photos'] }}</p>
                    <p class="text-xs text-gray-500">Photos</p>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 p-5 text-center">
                    <p class="text-2xl font-bold text-orange-600">
                        {{ $stats['avis'] ? number_format($stats['note'], 1, ',', '') : '–' }}
                    </p>
                    <p class="text-xs text-gray-500">Note ({{ $stats['avis'] }} avis)</p>
                </div>
            </div>

            {{-- Conseils --}}
            @if (! $pro->description || $stats['services'] === 0 || $stats['photos'] === 0)
                <section class="bg-orange-50 border border-orange-200 rounded-xl p-6">
                    <h2 class="font-semibold text-orange-800">Complétez votre profil pour attirer plus de clients</h2>
                    <ul class="mt-3 text-sm text-orange-900 space-y-1">
                        @if (! $pro->description)
                            <li>• Ajoutez une <a href="{{ route('pro.profil.edit') }}" class="underline">description</a> de votre activité</li>
                        @endif
                        @if ($stats['services'] === 0)
                            <li>• Ajoutez vos <a href="{{ route('pro.services.index') }}" class="underline">services</a> et vos prix indicatifs</li>
                        @endif
                        @if ($stats['photos'] === 0)
                            <li>• Ajoutez des <a href="{{ route('pro.photos.index') }}" class="underline">photos</a> de vos réalisations</li>
                        @endif
                    </ul>
                </section>
            @endif
        </div>
    </div>
</x-app-layout>