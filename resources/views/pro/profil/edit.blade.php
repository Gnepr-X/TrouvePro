<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mon profil</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <x-pro-menu />

            <form action="{{ route('pro.profil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Identité --}}
                <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-4">
                    <h2 class="font-semibold text-gray-900">Votre activité</h2>

                    <div class="flex items-center gap-4">
                        @if ($pro->photo_profil)
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($pro->photo_profil) }}"
                                 alt="Photo de profil" class="w-20 h-20 rounded-full object-cover">
                        @else
                            <div class="w-20 h-20 rounded-full bg-orange-100 text-orange-600 font-bold text-2xl flex items-center justify-center">
                                {{ \Illuminate\Support\Str::of($pro->nom_commercial)->substr(0, 2)->upper() }}
                            </div>
                        @endif
                        <div>
                            <label for="photo_profil" class="block text-sm font-medium text-gray-700">Photo de profil / logo</label>
                            <input type="file" id="photo_profil" name="photo_profil" accept="image/*" class="mt-1 text-sm">
                            <p class="text-xs text-gray-400">JPG, PNG ou WebP, 3 Mo maximum.</p>
                        </div>
                    </div>

                    <div>
                        <label for="nom_commercial" class="block text-sm font-medium text-gray-700">Nom de l'activité</label>
                        <input type="text" id="nom_commercial" name="nom_commercial" required maxlength="150"
                               value="{{ old('nom_commercial', $pro->nom_commercial) }}"
                               class="mt-1 w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="metier_id" class="block text-sm font-medium text-gray-700">Métier</label>
                            <select id="metier_id" name="metier_id" required
                                    class="mt-1 w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                                @foreach ($metiers as $metier)
                                    <option value="{{ $metier->id }}" @selected(old('metier_id', $pro->metier_id) == $metier->id)>{{ $metier->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="commune_id" class="block text-sm font-medium text-gray-700">Commune principale</label>
                            <select id="commune_id" name="commune_id" required
                                    class="mt-1 w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                                @foreach ($communes as $commune)
                                    <option value="{{ $commune->id }}" @selected(old('commune_id', $pro->commune_id) == $commune->id)>{{ $commune->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea id="description" name="description" rows="5" maxlength="2000"
                                  placeholder="Présentez votre activité, votre expérience, vos spécialités..."
                                  class="mt-1 w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">{{ old('description', $pro->description) }}</textarea>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="annees_experience" class="block text-sm font-medium text-gray-700">Années d'expérience</label>
                            <input type="number" id="annees_experience" name="annees_experience" min="0" max="80"
                                   value="{{ old('annees_experience', $pro->annees_experience) }}"
                                   class="mt-1 w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                        </div>
                        <div class="flex items-end">
                            <input type="hidden" name="disponible" value="0">
                            <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                                <input type="checkbox" name="disponible" value="1"
                                       @checked(old('disponible', $pro->disponible))
                                       class="rounded border-gray-300 text-orange-600 focus:ring-orange-500">
                                Je suis actuellement disponible
                            </label>
                        </div>
                    </div>
                </section>

                {{-- Coordonnées --}}
                <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-4">
                    <h2 class="font-semibold text-gray-900">Coordonnées</h2>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="telephone" class="block text-sm font-medium text-gray-700">Téléphone</label>
                            <input type="tel" id="telephone" name="telephone" required maxlength="20"
                                   value="{{ old('telephone', $pro->telephone) }}"
                                   class="mt-1 w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                        </div>
                        <div>
                            <label for="whatsapp" class="block text-sm font-medium text-gray-700">WhatsApp</label>
                            <input type="tel" id="whatsapp" name="whatsapp" maxlength="20"
                                   value="{{ old('whatsapp', $pro->whatsapp) }}"
                                   class="mt-1 w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                        </div>
                        <div>
                            <label for="email_contact" class="block text-sm font-medium text-gray-700">E-mail de contact</label>
                            <input type="email" id="email_contact" name="email_contact" maxlength="255"
                                   value="{{ old('email_contact', $pro->email_contact) }}"
                                   class="mt-1 w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                        </div>
                        <div>
                            <label for="adresse" class="block text-sm font-medium text-gray-700">Adresse / quartier</label>
                            <input type="text" id="adresse" name="adresse" maxlength="255"
                                   value="{{ old('adresse', $pro->adresse) }}"
                                   class="mt-1 w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
                        </div>
                    </div>
                </section>

                {{-- Zones d'intervention --}}
                <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <h2 class="font-semibold text-gray-900">Zones d'intervention</h2>
                    <p class="text-sm text-gray-500">Cochez les communes où vous acceptez de vous déplacer.</p>

                    @php $zonesCochees = old('zones', $zonesIds); @endphp
                    <div class="mt-4 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2">
                        @foreach ($communes as $commune)
                            <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                                <input type="checkbox" name="zones[]" value="{{ $commune->id }}"
                                       @checked(in_array($commune->id, $zonesCochees))
                                       class="rounded border-gray-300 text-orange-600 focus:ring-orange-500">
                                {{ $commune->nom }}
                            </label>
                        @endforeach
                    </div>
                </section>

                {{-- Position GPS --}}
                <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <h2 class="font-semibold text-gray-900">Ma position</h2>
                    <p class="text-sm text-gray-500">
                        Enregistrez votre position pour être mieux classé quand un client recherche « près de moi ».
                        Sans position, le centre de votre commune est utilisé.
                    </p>

                    <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', $pro->latitude) }}">
                    <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $pro->longitude) }}">

                    <div class="mt-4 flex flex-wrap items-center gap-3">
                        <button type="button" id="btn-position"
                                class="px-4 py-2 rounded-lg border border-orange-300 bg-orange-50 text-orange-700 text-sm font-semibold hover:bg-orange-100">
                            📍 Utiliser ma position actuelle
                        </button>
                        <button type="button" id="btn-effacer-position"
                                class="text-sm text-gray-500 hover:text-gray-700 underline">
                            Effacer ma position
                        </button>
                        <span id="position-etat" class="text-sm text-gray-600"></span>
                    </div>
                </section>

                <div class="flex justify-end">
                    <button type="submit"
                            class="px-6 py-2.5 rounded-lg bg-orange-600 text-white font-semibold hover:bg-orange-700">
                        Enregistrer mon profil
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var lat = document.getElementById('latitude');
            var lng = document.getElementById('longitude');
            var etat = document.getElementById('position-etat');
            var btn = document.getElementById('btn-position');
            var btnEffacer = document.getElementById('btn-effacer-position');

            function majEtat() {
                etat.textContent = (lat.value && lng.value)
                    ? '✅ Position enregistrée (pensez à cliquer sur « Enregistrer mon profil »).'
                    : 'Aucune position enregistrée.';
            }
            majEtat();

            btn.addEventListener('click', function () {
                if (!navigator.geolocation || window.isSecureContext === false) {
                    etat.textContent = 'La géolocalisation nécessite un appareil compatible et une connexion sécurisée (HTTPS).';
                    return;
                }
                etat.textContent = 'Localisation en cours...';
                navigator.geolocation.getCurrentPosition(function (p) {
                    lat.value = p.coords.latitude.toFixed(7);
                    lng.value = p.coords.longitude.toFixed(7);
                    majEtat();
                }, function () {
                    etat.textContent = 'Localisation refusée ou impossible.';
                }, { enableHighAccuracy: true, timeout: 10000 });
            });

            btnEffacer.addEventListener('click', function () {
                lat.value = '';
                lng.value = '';
                majEtat();
            });
        });
    </script>
</x-app-layout>