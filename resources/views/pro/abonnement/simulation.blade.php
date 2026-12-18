<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Simulation de paiement Wave</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto px-4">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 text-center">
                <p class="text-4xl">🌊</p>
                <h1 class="mt-3 text-lg font-bold text-gray-900">Page de paiement Wave (simulation)</h1>
                <p class="mt-1 text-xs text-blue-600">Mode test : aucun argent n'est débité.</p>

                <dl class="mt-6 text-sm space-y-2 text-left bg-gray-50 rounded-lg p-4">
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Forfait</dt>
                        <dd class="font-medium text-gray-800">{{ $paiement->plan->nom }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Montant</dt>
                        <dd class="font-bold text-gray-900">{{ number_format($paiement->montant, 0, ',', ' ') }} FCFA</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Référence</dt>
                        <dd class="font-mono text-xs text-gray-600">{{ $paiement->reference }}</dd>
                    </div>
                </dl>

                <form action="{{ route('pro.abonnement.simulation.confirmer', $paiement->reference) }}" method="POST" class="mt-6 space-y-3">
                    @csrf
                    <button type="submit" name="resultat" value="reussi"
                            class="w-full px-5 py-3 rounded-lg bg-green-600 text-white font-semibold hover:bg-green-700">
                        Simuler un paiement réussi
                    </button>
                    <button type="submit" name="resultat" value="echec"
                            class="w-full px-5 py-3 rounded-lg border border-red-300 text-red-700 font-semibold hover:bg-red-50">
                        Simuler un échec
                    </button>
                </form>

                <a href="{{ route('pro.abonnement.index') }}" class="mt-4 inline-block text-sm text-gray-500 hover:underline">
                    Annuler et revenir plus tard
                </a>
            </div>
        </div>
    </div>
</x-app-layout> 