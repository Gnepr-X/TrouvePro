@php
    $badges = [
        'reussi' => ['bg-green-100 text-green-800', 'Réussi'],
        'en_attente' => ['bg-yellow-100 text-yellow-800', 'En attente'],
        'echoue' => ['bg-red-100 text-red-800', 'Échoué'],
    ];

    $mensuel = $plans->firstWhere('code', 'mensuel');
    $annuel = $plans->firstWhere('code', 'annuel');
    $economie = ($mensuel && $annuel) ? ($mensuel->prix * 12 - $annuel->prix) : 0;
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mon abonnement</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <x-pro-menu />

            @if ($simulation)
                <div class="p-4 rounded-lg bg-blue-50 text-blue-800 border border-blue-200 text-sm">
                    🧪 <strong>Mode test :</strong> aucun vrai paiement n'est effectué. Une page de simulation Wave s'ouvrira.
                </div>
            @endif

            {{-- État actuel --}}
            <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h2 class="font-semibold text-gray-900">Abonnement actuel</h2>

                @if ($abonnement)
                    <p class="mt-3 text-gray-700">
                        <span class="font-semibold text-green-700">Actif</span>
                        jusqu'au <strong>{{ $abonnement->fin_le->format('d/m/Y') }}</strong>
                        ({{ $abonnement->joursRestants() }} jour(s) restant(s))
                    </p>
                    <p class="mt-1 text-sm text-gray-500">
                        Vous pouvez renouveler dès maintenant : la nouvelle période s'ajoute à la fin de la période en cours, sans perte de jours.
                    </p>
                @else
                    <p class="mt-3 text-gray-700">
                        <span class="font-semibold text-red-600">Aucun abonnement actif.</span>
                        Votre profil est invisible pour les visiteurs tant que vous n'avez pas souscrit un forfait.
                    </p>
                @endif
            </section>

            {{-- Forfaits --}}
            <section>
                <h2 class="font-semibold text-gray-900 mb-3">
                    {{ $abonnement ? 'Renouveler mon abonnement' : 'Choisir un forfait' }}
                </h2>

                <div class="grid gap-5 sm:grid-cols-2">
                    @foreach ($plans as $plan)
                        <div class="bg-white rounded-xl border {{ $plan->code === 'annuel' ? 'border-orange-400 ring-1 ring-orange-300' : 'border-gray-200' }} shadow-sm p-6 flex flex-col">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-semibold text-gray-900">{{ $plan->nom }}</h3>
                                @if ($plan->code === 'annuel' && $economie > 0)
                                    <span class="px-2 py-1 rounded-full bg-orange-100 text-orange-700 text-xs font-semibold">
                                        Économisez {{ number_format($economie, 0, ',', ' ') }} FCFA
                                    </span>
                                @endif
                            </div>

                            <p class="mt-4 text-3xl font-bold text-gray-900">
                                {{ number_format($plan->prix, 0, ',', ' ') }}
                                <span class="text-base font-medium text-gray-500">FCFA</span>
                            </p>
                            <p class="text-sm text-gray-500">
                                pour {{ $plan->code === 'annuel' ? '12 mois' : $plan->duree_jours.' jours' }}
                            </p>

                            <ul class="mt-4 text-sm text-gray-600 space-y-1 flex-1">
                                <li>✅ Profil visible dans les recherches</li>
                                <li>✅ Contacts directs et demandes de rendez-vous</li>
                                <li>✅ Photos, services et avis clients</li>
                            </ul>

                            <form action="{{ route('pro.abonnement.payer') }}" method="POST" class="mt-6">
                                @csrf
                                <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                                <button type="submit"
                                        class="w-full px-5 py-3 rounded-lg bg-sky-500 text-white font-semibold hover:bg-sky-600">
                                    Payer avec Wave
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Historique --}}
            <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h2 class="font-semibold text-gray-900">Historique des paiements</h2>

                @if ($paiements->count())
                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-left text-gray-400 border-b border-gray-100">
                                    <th class="py-2 pr-4 font-medium">Date</th>
                                    <th class="py-2 pr-4 font-medium">Forfait</th>
                                    <th class="py-2 pr-4 font-medium">Montant</th>
                                    <th class="py-2 pr-4 font-medium">Référence</th>
                                    <th class="py-2 pr-4 font-medium">Statut</th>
                                    <th class="py-2"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($paiements as $paiement)
                                    @php $badge = $badges[$paiement->statut] ?? $badges['en_attente']; @endphp
                                    <tr>
                                        <td class="py-3 pr-4 whitespace-nowrap">{{ $paiement->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="py-3 pr-4">{{ $paiement->plan->nom }}</td>
                                        <td class="py-3 pr-4 whitespace-nowrap">{{ number_format($paiement->montant, 0, ',', ' ') }} FCFA</td>
                                        <td class="py-3 pr-4 font-mono text-xs text-gray-500">{{ $paiement->reference }}</td>
                                        <td class="py-3 pr-4">
                                            <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $badge[0] }}">{{ $badge[1] }}</span>
                                        </td>
                                        <td class="py-3 text-right">
                                            @if ($paiement->statut === 'en_attente' && $paiement->wave_checkout_id)
                                                <form action="{{ route('pro.abonnement.verifier', $paiement->reference) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="text-orange-600 hover:underline whitespace-nowrap">
                                                        Vérifier mon paiement
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="mt-3 text-sm text-gray-400">Aucun paiement pour le moment.</p>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>