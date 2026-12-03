<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Concerns\SendsRegistrationConfirmations;
use App\Http\Controllers\Controller;
use App\Models\TestRegistration;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TestController extends Controller
{
    use SendsRegistrationConfirmations;

    public function show(Request $request)
    {
        if ($request->has('new')) {
            $request->session()->forget('test_registration');
        }

        return view('front.test.index', [
            'registration' => session('test_registration'),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'prenoms' => ['required', 'string', 'max:150'],
            'departement' => ['required', 'string', Rule::in(config('registration.departments'))],
            'commune' => ['required', 'string', 'max:150'],
            'school' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'level' => ['required', 'string', 'max:50', Rule::in(config('test_tauf.levels'))],
        ], [
            'name.required' => 'Veuillez indiquer votre nom.',
            'prenoms.required' => 'Veuillez indiquer vos prénoms.',
            'departement.required' => 'Veuillez choisir un département.',
            'departement.in' => 'Veuillez choisir un département valide.',
            'commune.required' => 'Veuillez indiquer votre commune.',
            'school.required' => 'Veuillez indiquer votre établissement.',
            'email.required' => 'Veuillez indiquer votre adresse e-mail.',
            'email.email' => 'Veuillez saisir une adresse e-mail valide.',
            'phone.required' => 'Veuillez indiquer le contact du parent.',
            'level.required' => 'Veuillez choisir une classe.',
            'level.in' => 'Veuillez choisir une classe valide.',
        ]);

        $registration = TestRegistration::create($validated + ['ip_address' => $request->ip()]);

        $emailSent = $this->sendRegistrationConfirmation(
            $registration->email,
            $registration->prenoms.' '.$registration->name,
            'Test TAUF',
            [
                'Nom' => $registration->name,
                'Prénoms' => $registration->prenoms,
                'Département' => $registration->departement,
                'Commune' => $registration->commune,
                'Établissement' => $registration->school,
                'Classe' => $registration->level,
                'E-mail' => $registration->email,
                'Contact du parent' => $registration->phone,
                'Frais d’inscription' => config('registration.fee_label'),
                'Date d’inscription' => $registration->created_at->format('d/m/Y à H:i'),
            ],
        );

        return redirect()->route('test.show')->with('test_registration', [
            'name' => $registration->name,
            'prenoms' => $registration->prenoms,
            'departement' => $registration->departement,
            'commune' => $registration->commune,
            'school' => $registration->school,
            'email' => $registration->email,
            'phone' => $registration->phone,
            'level' => $registration->level,
            'date' => $registration->created_at->format('d/m/Y à H:i'),
            'email_sent' => $emailSent,
        ]);
    }
}
