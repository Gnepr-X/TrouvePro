<?php

namespace App\Http\Controllers\Pro;

use App\Http\Controllers\Controller;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    private const MAX_PHOTOS = 12;

    public function index(Request $request)
    {
        $pro = $request->attributes->get('professionnel');
        $photos = $pro->photos()->latest('photos.created_at')->get();

        return view('pro.photos.index', [
            'photos' => $photos,
            'max' => self::MAX_PHOTOS,
        ]);
    }

    public function store(Request $request)
    {
        $pro = $request->attributes->get('professionnel');

        $restant = self::MAX_PHOTOS - $pro->photos()->count();

        if ($restant <= 0) {
            return back()->with('error', 'Vous avez atteint la limite de '.self::MAX_PHOTOS.' photos. Supprimez-en pour en ajouter.');
        }

        $request->validate([
            'photos' => ['required', 'array', 'max:6'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $fichiers = array_slice($request->file('photos'), 0, $restant);

        foreach ($fichiers as $fichier) {
            $chemin = $fichier->store('professionnels/'.$pro->id, 'public');

            Photo::create([
                'professionnel_id' => $pro->id,
                'chemin' => $chemin,
            ]);
        }

        $message = count($fichiers).' photo(s) ajoutée(s).';
        if (count($request->file('photos')) > $restant) {
            $message .= ' Certaines photos ont été ignorées (limite de '.self::MAX_PHOTOS.' atteinte).';
        }

        return back()->with('success', $message);
    }

    public function destroy(Request $request, Photo $photo)
    {
        $pro = $request->attributes->get('professionnel');
        abort_unless($photo->professionnel_id === $pro->id, 404);

        Storage::disk('public')->delete($photo->chemin);
        $photo->delete();

        return back()->with('success', 'Photo supprimée.');
    }
}