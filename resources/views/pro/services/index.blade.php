<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mes services</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <x-pro-menu />

            {{-- Ajout --}}
            <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h2 class="font-semibold text-gray-900">Ajouter un service</h2>

                <form action="{{ route('pro.services.store') }}" method="POST" class="mt-4 grid gap-4 sm:grid-cols-3">
                    @csrf
                    <div class="sm:col-span-2">
                        <label for="titre" class="block text-sm font-medium text-gray-700">Titre</label>
                        <input type="text" id="titre" name="titre" required maxlength="150"
                               placeholder="Ex : Réparation de fuite"
                               class="mt-1 w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                    </div>
                    <div>
                        <label for="prix_indicatif" class="block text-sm font-medium text-gray-700">Prix indicatif (FCFA)</label>
                        <input type="number" id="prix_indicatif" name="prix_indicatif" min="0"
                               class="mt-1 w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                    </div>
                    <div class="sm:col-span-3">
                        <label for="description" class="block text-sm font-medium text-gray-700">Description (facultatif)</label>
                        <input type="text" id="description" name="description" maxlength="500"
                               class="mt-1 w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                    </div>
                    <div class="sm:col-span-3 flex justify-end">
                        <button type="submit"
                                class="px-5 py-2.5 rounded-lg bg-orange-600 text-white font-semibold hover:bg-orange-700">
                            Ajouter
                        </button>
                    </div>
                </form>
            </section>

            {{-- Liste --}}
            <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h2 class="font-semibold text-gray-900">Vos services ({{ $services->count() }})</h2>

                @forelse ($services as $service)
                    <div class="mt-4 border border-gray-200 rounded-lg p-4">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="font-medium text-gray-800">{{ $service->titre }}</p>
                                @if ($service->description)
                                    <p class="text-sm text-gray-500">{{ $service->description }}</p>
                                @endif
                                @if ($service->prix_indicatif !== null)
                                    <p class="text-sm font-semibold text-orange-600">
                                        {{ number_format($service->prix_indicatif, 0, ',', ' ') }} FCFA
                                    </p>
                                @endif
                            </div>

                            <form action="{{ route('pro.services.destroy', $service) }}" method="POST"
                                  onsubmit="return confirm('Supprimer ce service ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm text-red-600 hover:underline">Supprimer</button>
                            </form>
                        </div>

                        <details class="mt-3">
                            <summary class="cursor-pointer text-sm text-orange-600">Modifier</summary>
                            <form action="{{ route('pro.services.update', $service) }}" method="POST"
                                  class="mt-3 grid gap-3 sm:grid-cols-3">
                                @csrf
                                @method('PUT')
                                <div class="sm:col-span-2">
                                    <input type="text" name="titre" required maxlength="150" value="{{ $service->titre }}"
                                           class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                                </div>
                                <div>
                                    <input type="number" name="prix_indicatif" min="0" value="{{ $service->prix_indicatif }}"
                                           placeholder="Prix (FCFA)"
                                           class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                                </div>
                                <div class="sm:col-span-3">
                                    <input type="text" name="description" maxlength="500" value="{{ $service->description }}"
                                           placeholder="Description"
                                           class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                                </div>
                                <div class="sm:col-span-3 flex justify-end">
                                    <button type="submit"
                                            class="px-4 py-2 rounded-lg bg-gray-800 text-white text-sm font-semibold hover:bg-gray-900">
                                        Enregistrer
                                    </button>
                                </div>
                            </form>
                        </details>
                    </div>
                @empty
                    <p class="mt-3 text-sm text-gray-400">Vous n'avez pas encore ajouté de service.</p>
                @endforelse
            </section>
        </div>
    </div>
</x-app-layout>