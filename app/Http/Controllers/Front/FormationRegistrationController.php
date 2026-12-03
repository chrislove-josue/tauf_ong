<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Formation;
use App\Models\FormationRegistration;
use Illuminate\Http\Request;

class FormationRegistrationController extends Controller
{
    public function show(Request $request, Formation $formation)
    {
        abort_unless($formation->status === 'publie', 404);

        if ($request->has('new')) {
            $request->session()->forget('formation_registration');
        }

        return view('front.formations.registration', [
            'formation' => $formation,
            'registration' => session('formation_registration'),
        ]);
    }

    public function store(Request $request, Formation $formation)
    {
        abort_unless($formation->status === 'publie', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'prenoms' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
        ], [
            'name.required' => 'Veuillez indiquer votre nom.',
            'prenoms.required' => 'Veuillez indiquer vos prénoms.',
            'email.required' => 'Veuillez indiquer votre adresse e-mail.',
            'email.email' => 'Veuillez saisir une adresse e-mail valide.',
            'phone.required' => 'Veuillez indiquer votre contact.',
        ]);

        $registration = FormationRegistration::create($validated + [
            'formation_id' => $formation->id,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('formations.registration.show', $formation)->with('formation_registration', [
            'name' => $registration->name,
            'prenoms' => $registration->prenoms,
            'email' => $registration->email,
            'phone' => $registration->phone,
            'formation' => $formation->title,
            'date' => $registration->created_at->format('d/m/Y à H:i'),
        ]);
    }
}
