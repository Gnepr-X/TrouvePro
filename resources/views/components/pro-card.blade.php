@props(['pro'])

@php
    $initiales = \Illuminate\Support\Str::of($pro->nom_commercial)->substr(0, 2)->upper();
    $note = $pro->note_moyenne ? round($pro->note_moyenne, 1) : null;

    // Distance (présente uniquement quand un tri par proximité est actif)
    $distanceTexte = null;
    if ($pro->distance_km !== null) {
        $km = (float) $pro->distance_km;
        if ($km < 0.01) {
            $distanceTexte = 'à moins de 10 m';
        } elseif ($km < 1) {
            $distanceTexte = 'à '.(round($km * 100) * 10).' m';
        } else {
            $distanceTexte = 'à '.number_format($km, 1, ',', ' ').' km';
        }
    }
@endphp

<article class="bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-md transition flex flex-col">
    <div class="p-5 flex gap-4">

        {{-- Photo ou initiales --}}
        @if ($pro->photo_profil)
            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($pro->photo_profil) }}"
                 alt="{{ $pro->nom_commercial }}"
                 class="w-16 h-16 rounded-full object-cover shrink-0">
        @else
            <div class="w-16 h-16 rounded-full bg-orange-100 text-orange-600 font-bold text-xl flex items-center justify-center shrink-0">
                {{ $initiales }}
            </div>
        @endif

        <div class="min-w-0 flex-1">
            <h3 class="font-semibold text-gray-900 truncate">{{ $pro->nom_commercial }}</h3>
            <p class="text-sm text-orange-600 font-medium">{{ $pro->metier->nom }}</p>
            <p class="text-sm text-gray-500 flex items-center gap-1">
                <span>📍</span>
                {{ $pro->commune->nom }}
                @if ($distanceTexte)
                    <span class="text-gray-400">·</span>
                    <span class="font-medium text-gray-700">{{ $distanceTexte }}</span>
                @endif
            </p>
        </div>
    </div>

    <div class="px-5 pb-4 flex-1">
        {{-- Note --}}
        <div class="flex items-center gap-2 text-sm">
            @if ($note)
                <span class="text-yellow-500">
                    @for ($i = 1; $i <= 5; $i++)
                        {{ $i <= round($note) ? '★' : '☆' }}
                    @endfor
                </span>
                <span class="font-medium text-gray-700">{{ number_format($note, 1, ',', '') }}</span>
                <span class="text-gray-400">({{ $pro->avis_count }} avis)</span>
            @else
                <span class="text-gray-400">Pas encore d'avis</span>
            @endif
        </div>

        {{-- Description --}}
        @if ($pro->description)
            <p class="mt-3 text-sm text-gray-600">
                {{ \Illuminate\Support\Str::limit($pro->description, 110) }}
            </p>
        @endif

        {{-- Badges --}}
        <div class="mt-3 flex flex-wrap gap-2 text-xs">
            @if ($pro->disponible)
                <span class="px-2 py-1 rounded-full bg-green-100 text-green-700 font-medium">Disponible</span>
            @else
                <span class="px-2 py-1 rounded-full bg-gray-100 text-gray-500 font-medium">Indisponible</span>
            @endif

            @if ($pro->annees_experience)
                <span class="px-2 py-1 rounded-full bg-gray-100 text-gray-600">
                    {{ $pro->annees_experience }} {{ $pro->annees_experience > 1 ? 'ans' : 'an' }} d'expérience
                </span>
            @endif
        </div>
    </div>

    {{-- Actions --}}
    <div class="px-5 pb-5 flex gap-2">
        <a href="tel:{{ preg_replace('/\s+/', '', $pro->telephone) }}"
           class="flex-1 text-center px-3 py-2 rounded-lg bg-orange-600 text-white text-sm font-semibold hover:bg-orange-700">
            📞 Appeler
        </a>

        @if (Route::has('pros.show'))
            <a href="{{ route('pros.show', $pro->slug) }}"
               class="flex-1 text-center px-3 py-2 rounded-lg border border-gray-300 text-gray-700 text-sm font-semibold hover:bg-gray-50">
                Voir le profil
            </a>
        @endif
    </div>
</article>