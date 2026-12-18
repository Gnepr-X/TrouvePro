@php
    $badges = [
        'en_attente' => ['bg-yellow-100 text-yellow-800', 'En attente'],
        'confirme' => ['bg-green-100 text-green-800', 'Confirmé'],
        'refuse' => ['bg-red-100 text-red-800', 'Refusé'],
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Demandes de rendez-vous</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <x-pro-menu />

            @forelse ($rendezVous as $rdv)
                @php
                    $badge = $badges[$rdv->statut] ?? $badges['en_attente'];
                    $numero = \App\Models\Professionnel::formaterNumeroInternational($rdv->telephone_client);
                @endphp

                <article class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="font-semibold text-gray-900">{{ $rdv->nom_client }}</p>
                            <p class="text-sm text-gray-500">
                                📅 {{ $rdv->date_souhaitee->format('d/m/Y à H:i') }}
                            </p>
                            <p class="text-sm">
                                📞
                                <a href="tel:+{{ $numero }}" class="text-orange-600 hover:underline">{{ $rdv->telephone_client }}</a>
                                @if ($numero)
                                    ·
                                    <a href="https://wa.me/{{ $numero }}" target="_blank" rel="noopener"
                                       class="text-green-600 hover:underline">WhatsApp</a>
                                @endif
                            </p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $badge[0] }}">{{ $badge[1] }}</span>
                    </div>

                    @if ($rdv->message)
                        <p class="mt-3 text-sm text-gray-600 bg-gray-50 rounded-lg p-3 whitespace-pre-line">{{ $rdv->message }}</p>
                    @endif

                    @if ($rdv->statut === 'en_attente')
                        <div class="mt-4 flex gap-2">
                            <form action="{{ route('pro.rendez-vous.update', $rdv) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="statut" value="confirme">
                                <button type="submit"
                                        class="px-4 py-2 rounded-lg bg-green-600 text-white text-sm font-semibold hover:bg-green-700">
                                    Confirmer
                                </button>
                            </form>
                            <form action="{{ route('pro.rendez-vous.update', $rdv) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="statut" value="refuse">
                                <button type="submit"
                                        class="px-4 py-2 rounded-lg border border-red-300 text-red-700 text-sm font-semibold hover:bg-red-50">
                                    Refuser
                                </button>
                            </form>
                        </div>
                    @endif
                </article>
            @empty
                <div class="bg-white rounded-xl border border-dashed border-gray-300 p-10 text-center">
                    <p class="text-4xl">📭</p>
                    <p class="mt-3 text-gray-600">Aucune demande de rendez-vous pour le moment.</p>
                </div>
            @endforelse

            <div>
                {{ $rendezVous->links() }}
            </div>
        </div>
    </div>
</x-app-layout>