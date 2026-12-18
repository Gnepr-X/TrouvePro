@php
    $proMenu = auth()->user()->professionnel;
    $enAttente = $proMenu
        ? $proMenu->rendezVous()->where('statut', 'en_attente')->count()
        : 0;

    $liens = [
        ['route' => 'pro.dashboard', 'actif' => 'pro.dashboard', 'texte' => 'Tableau de bord'],
        ['route' => 'pro.profil.edit', 'actif' => 'pro.profil.*', 'texte' => 'Mon profil'],
        ['route' => 'pro.services.index', 'actif' => 'pro.services.*', 'texte' => 'Services'],
        ['route' => 'pro.photos.index', 'actif' => 'pro.photos.*', 'texte' => 'Photos'],
        ['route' => 'pro.rendez-vous.index', 'actif' => 'pro.rendez-vous.*', 'texte' => 'Rendez-vous'],
        ['route' => 'pro.abonnement.index', 'actif' => 'pro.abonnement.*', 'texte' => 'Abonnement'],
    ];
@endphp

<nav class="bg-white rounded-xl border border-gray-200 shadow-sm p-2 flex gap-1 overflow-x-auto text-sm font-medium">
    @foreach ($liens as $lien)
        <a href="{{ route($lien['route']) }}"
           class="px-4 py-2 rounded-lg whitespace-nowrap {{ request()->routeIs($lien['actif']) ? 'bg-orange-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
            {{ $lien['texte'] }}
            @if ($lien['route'] === 'pro.rendez-vous.index' && $enAttente > 0)
                <span class="ml-1 inline-flex items-center justify-center px-2 py-0.5 rounded-full text-xs bg-red-500 text-white">{{ $enAttente }}</span>
            @endif
        </a>
    @endforeach
</nav>

@if (session('success'))
    <div class="p-4 rounded-lg bg-green-50 text-green-800 border border-green-200 text-sm">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="p-4 rounded-lg bg-red-50 text-red-800 border border-red-200 text-sm">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="p-4 rounded-lg bg-red-50 text-red-800 border border-red-200 text-sm">
        <p class="font-semibold">Veuillez corriger les erreurs suivantes :</p>
        <ul class="mt-1 list-disc list-inside">
            @foreach ($errors->all() as $erreur)
                <li>{{ $erreur }}</li>
            @endforeach
        </ul>
    </div>
@endif