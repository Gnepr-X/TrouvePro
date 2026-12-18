<x-guest-layout>
    <div class="mb-4 text-center">
        <h1 class="text-xl font-bold text-gray-900">Inscription professionnel</h1>
        <p class="mt-1 text-sm text-gray-500">Créez votre compte pour présenter votre activité aux clients.</p>
    </div>

    <form method="POST" action="{{ route('pro.register') }}">
        @csrf

        <div>
            <x-input-label for="name" value="Votre nom complet" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="nom_commercial" value="Nom de votre activité (affiché aux clients)" />
            <x-text-input id="nom_commercial" class="block mt-1 w-full" type="text" name="nom_commercial" :value="old('nom_commercial')" required />
            <x-input-error :messages="$errors->get('nom_commercial')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="metier_id" value="Votre métier" />
            <select id="metier_id" name="metier_id" required
                    class="block mt-1 w-full border-gray-300 focus:border-orange-500 focus:ring-orange-500 rounded-md shadow-sm">
                <option value="">Choisir un métier</option>
                @foreach ($metiers as $metier)
                    <option value="{{ $metier->id }}" @selected(old('metier_id') == $metier->id)>{{ $metier->nom }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('metier_id')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="commune_id" value="Votre commune principale" />
            <select id="commune_id" name="commune_id" required
                    class="block mt-1 w-full border-gray-300 focus:border-orange-500 focus:ring-orange-500 rounded-md shadow-sm">
                <option value="">Choisir une commune</option>
                @foreach ($communes as $commune)
                    <option value="{{ $commune->id }}" @selected(old('commune_id') == $commune->id)>{{ $commune->nom }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('commune_id')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="telephone" value="Téléphone" />
            <x-text-input id="telephone" class="block mt-1 w-full" type="tel" name="telephone" :value="old('telephone')" required placeholder="07 00 00 00 00" />
            <x-input-error :messages="$errors->get('telephone')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" value="E-mail" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Mot de passe" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Confirmer le mot de passe" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-6">
            <button type="submit"
                    class="w-full px-4 py-2.5 rounded-lg bg-orange-600 text-white font-semibold hover:bg-orange-700">
                Créer mon compte professionnel
            </button>
        </div>

        <p class="mt-4 text-center text-sm text-gray-500">
            Déjà inscrit ?
            <a href="{{ route('login') }}" class="text-orange-600 hover:underline">Se connecter</a>
        </p>
    </form>
</x-guest-layout>