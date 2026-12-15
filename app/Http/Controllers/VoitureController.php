<?php

namespace App\Http\Controllers;

use App\Models\Voiture;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class VoitureController extends Controller
{
    public function index()
    {
        $voitures = Voiture::latest()->get();
        return view('voitures.index', compact('voitures'));
    }

    public function create()
    {
        return view('voitures.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->regles(), $this->messages());
        $data['disponible'] = $request->boolean('disponible');
        $data['climatisation'] = $request->boolean('climatisation');
        $data['photo'] = $this->enregistrerPhoto($request);

        Voiture::create($data);

        return redirect()->route('voitures.index')->with('success', "Voiture ajout\u{e9}e.");
    }

    public function edit(Voiture $voiture)
    {
        return view('voitures.edit', compact('voiture'));
    }

    public function update(Request $request, Voiture $voiture)
    {
        $data = $request->validate($this->regles($voiture->id), $this->messages());
        $data['disponible'] = $request->boolean('disponible');
        $data['climatisation'] = $request->boolean('climatisation');
        unset($data['photo']);

        if ($request->hasFile('photo')) {
            $this->supprimerPhoto($voiture->photo);
            $data['photo'] = $this->enregistrerPhoto($request);
        } elseif ($request->boolean('supprimer_photo')) {
            $this->supprimerPhoto($voiture->photo);
            $data['photo'] = null;
        }

        $voiture->update($data);

        return redirect()->route('voitures.index')->with('success', "Voiture modifi\u{e9}e.");
    }

    public function destroy(Voiture $voiture)
    {
        if ($voiture->reservations()->exists() || $voiture->demandes()->exists()) {
            return back()->withErrors(['suppression' => "Impossible de supprimer : cette voiture a des r\u{e9}servations ou des demandes."]);
        }

        $this->supprimerPhoto($voiture->photo);
        $voiture->delete();

        return redirect()->route('voitures.index')->with('success', "Voiture supprim\u{e9}e.");
    }

    private function regles(?int $ignorerId = null): array
    {
        return [
            'marque' => 'required|string|max:255',
            'modele' => 'required|string|max:255',
            'immatriculation' => ['required', 'string', 'max:50', Rule::unique('voitures', 'immatriculation')->ignore($ignorerId)],
            'prix_par_jour' => 'required|numeric|min:0',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'annee' => 'nullable|integer|min:1990|max:2100',
            'carburant' => 'nullable|string|max:30',
            'boite' => 'nullable|string|max:30',
            'places' => 'nullable|integer|min:1|max:20',
            'portes' => 'nullable|integer|min:1|max:8',
            'bagages' => 'nullable|integer|min:0|max:20',
            'couleur' => 'nullable|string|max:30',
            'puissance' => 'nullable|string|max:30',
            'kilometrage' => 'nullable|integer|min:0|max:2000000',
            'km_inclus' => 'nullable|string|max:50',
            'etat' => 'nullable|in:excellent,tres_bon,bon,correct',
            'dernier_entretien' => 'nullable|date',
            'caution' => 'nullable|numeric|min:0',
            'options' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:1000',
        ];
    }

    private function messages(): array
    {
        return [
            'required' => 'Le champ :attribute est obligatoire.',
            'unique' => "Cette valeur existe d\u{e9}j\u{e0}.",
            'numeric' => 'Le champ :attribute doit \u{ea}tre un nombre.',
            'integer' => 'Le champ :attribute doit \u{ea}tre un nombre entier.',
            'photo.image' => 'Le fichier doit \u{ea}tre une image.',
            'photo.mimes' => 'Formats accept\u{e9}s : jpg, png, webp.',
            'photo.max' => "La photo ne doit pas d\u{e9}passer 4 Mo.",
            'photo.uploaded' => "La photo n'a pas pu \u{ea}tre envoy\u{e9}e (trop lourde ?).",
        ];
    }

    private function enregistrerPhoto(Request $request): ?string
    {
        if (! $request->hasFile('photo')) {
            return null;
        }

        $fichier = $request->file('photo');
        $nom = 'voiture_' . Str::random(16) . '.' . $fichier->extension();
        $fichier->move(public_path('images/voitures'), $nom);

        return $nom;
    }

    private function supprimerPhoto(?string $nom): void
    {
        if ($nom && file_exists(public_path('images/voitures/' . $nom))) {
            @unlink(public_path('images/voitures/' . $nom));
        }
    }
}