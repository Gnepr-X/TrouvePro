@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ? $title.' | ' : '' }}{{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-800 flex flex-col min-h-screen">

    {{-- ============ En-tête ============ --}}
    <header class="bg-white border-b border-gray-200 sticky top-0 z-40" x-data="{ ouvert: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                <a href="{{ route('home') }}" class="flex items-center gap-2 text-xl font-bold text-orange-600">
                    <span class="text-2xl">🛠️</span>
                    <span>{{ config('app.name') }}</span>
                </a>

                {{-- Menu ordinateur --}}
                <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
                    <a href="{{ route('home') }}" class="text-gray-600 hover:text-orange-600">Accueil</a>
                    <a href="{{ route('recherche') }}" class="text-gray-600 hover:text-orange-600">Trouver un pro</a>

                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="px-4 py-2 rounded-lg bg-orange-600 text-white hover:bg-orange-700">
                            Mon espace
                        </a>
                    @else
                        <a href="{{ route('pro.register') }}" class="text-gray-600 hover:text-orange-600">Devenir pro</a>
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-orange-600">Connexion</a>
                        <a href="{{ route('register') }}"
                           class="px-4 py-2 rounded-lg bg-orange-600 text-white hover:bg-orange-700">
                            Inscription
                        </a>
                    @endauth
                </nav>

                {{-- Bouton menu mobile --}}
                <button type="button" @click="ouvert = !ouvert"
                        class="md:hidden inline-flex items-center justify-center p-2 rounded-md text-gray-600 hover:bg-gray-100"
                        aria-label="Ouvrir le menu">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path x-show="!ouvert" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="ouvert" x-cloak stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Menu mobile --}}
        <div x-show="ouvert" x-cloak class="md:hidden border-t border-gray-200 bg-white">
            <div class="px-4 py-3 space-y-1 text-sm font-medium">
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">Accueil</a>
                <a href="{{ route('recherche') }}" class="block px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">Trouver un pro</a>

                @auth
                    <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-md bg-orange-600 text-white">Mon espace</a>
                @else
                    <a href="{{ route('pro.register') }}" class="block px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">Devenir pro</a>
                    <a href="{{ route('login') }}" class="block px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">Connexion</a>
                    <a href="{{ route('register') }}" class="block px-3 py-2 rounded-md bg-orange-600 text-white">Inscription</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- ============ Messages flash ============ --}}
    @if (session('success') || session('error'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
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
        </div>
    @endif

    {{-- ============ Contenu ============ --}}
    <main class="flex-1">
        {{ $slot }}
    </main>

    {{-- ============ Pied de page ============ --}}
    <footer class="bg-gray-900 text-gray-300 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid gap-8 sm:grid-cols-3">
            <div>
                <p class="text-lg font-bold text-white flex items-center gap-2">
                    <span>🛠️</span> {{ config('app.name') }}
                </p>
                <p class="mt-3 text-sm text-gray-400">
                    Trouvez rapidement un professionnel près de chez vous à Abidjan : plombier, électricien, maçon et bien d'autres.
                </p>
            </div>

            <div>
                <p class="font-semibold text-white">Navigation</p>
                <ul class="mt-3 space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-white">Accueil</a></li>
                    <li><a href="{{ route('recherche') }}" class="hover:text-white">Trouver un pro</a></li>
                    @guest
                        <li><a href="{{ route('pro.register') }}" class="hover:text-white">Devenir professionnel</a></li>
                    @endguest
                </ul>
            </div>

            <div>
                <p class="font-semibold text-white">Contact</p>
                <ul class="mt-3 space-y-2 text-sm text-gray-400">
                    <li>Abidjan, Côte d'Ivoire</li>
                    <li>contact@trouvepro.com</li>
                </ul>
            </div>
        </div>

        <div class="border-t border-gray-800 py-4 text-center text-xs text-gray-500">
            &copy; {{ date('Y') }} {{ config('app.name') }}. Tous droits réservés.
        </div>
    </footer>
</body>
</html> 