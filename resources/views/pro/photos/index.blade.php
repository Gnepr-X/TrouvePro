<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mes photos</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <x-pro-menu />

            <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h2 class="font-semibold text-gray-900">Ajouter des photos de vos réalisations</h2>
                <p class="text-sm text-gray-500">
                    {{ $photos->count() }} / {{ $max }} photos. Jusqu'à 6 images à la fois, 3 Mo maximum chacune (JPG, PNG, WebP).
                </p>

                <form action="{{ route('pro.photos.store') }}" method="POST" enctype="multipart/form-data"
                      class="mt-4 flex flex-col sm:flex-row sm:items-center gap-3">
                    @csrf
                    <input type="file" name="photos[]" multiple required accept="image/*" class="text-sm">
                    <button type="submit"
                            class="px-5 py-2.5 rounded-lg bg-orange-600 text-white font-semibold hover:bg-orange-700">
                        Envoyer
                    </button>
                </form>
            </section>

            <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h2 class="font-semibold text-gray-900">Votre galerie</h2>

                @if ($photos->count())
                    <div class="mt-4 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                        @foreach ($photos as $photo)
                            <div class="relative group">
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($photo->chemin) }}"
                                     alt="Réalisation" class="w-full h-36 object-cover rounded-lg" loading="lazy">

                                <form action="{{ route('pro.photos.destroy', $photo) }}" method="POST"
                                      onsubmit="return confirm('Supprimer cette photo ?');"
                                      class="absolute top-2 right-2">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-2 py-1 rounded-md bg-red-600 text-white text-xs font-semibold hover:bg-red-700">
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="mt-3 text-sm text-gray-400">Aucune photo pour le moment.</p>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>