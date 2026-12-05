<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Concerns\SendsRegistrationConfirmations;
use App\Http\Controllers\Controller;
use App\Models\Formation;
use App\Models\FormationRegistration;
use Illuminate\Http\Request;

class FormationRegistrationController extends Controller
{
    use SendsRegistrationConfirmations;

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
        ]);

        $emailSent = $this->sendRegistrationConfirmation(
            $registration->email,
            $registration->prenoms.' '.$registration->name,
            'Formation : '.$formation->title,
            [
                'Nom' => $registration->name,
                'Prénoms' => $registration->prenoms,
                'E-mail' => $registration->email,
                'Contact' => $registration->phone,
                'Formation' => $formation->title,
                'Frais d’inscription' => config('registration.fee_label'),
                'Date d’inscription' => $registration->created_at->format('d/m/Y à H:i'),
            ],
        );

        return redirect()->route('formations.show', $formation)->with('formation_registration', [
            'name' => $registration->name,
            'prenoms' => $registration->prenoms,
            'email' => $registration->email,
            'phone' => $registration->phone,
            'formation' => $formation->title,
            'date' => $registration->created_at->format('d/m/Y à H:i'),
            'email_sent' => $emailSent,
        ]);
    }
}
