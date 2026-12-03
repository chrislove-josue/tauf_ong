<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\DicteeRegistration;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DicteeController extends Controller
{
    public function show(Request $request)
    {
        if ($request->has('new')) {
            $request->session()->forget('dictee_registration');
        }

        return view('front.dictee.registration', [
            'registration' => session('dictee_registration'),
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
            'level' => ['required', 'string', Rule::in(config('dictee.levels'))],
        ], [
            'name.required' => 'Veuillez indiquer le nom de l’élève.',
            'prenoms.required' => 'Veuillez indiquer ses prénoms.',
            'departement.required' => 'Veuillez choisir un département.',
            'departement.in' => 'Veuillez choisir un département valide.',
            'commune.required' => 'Veuillez indiquer la commune.',
            'school.required' => 'Veuillez indiquer l’établissement.',
            'email.required' => 'Veuillez indiquer une adresse e-mail.',
            'email.email' => 'Veuillez saisir une adresse e-mail valide.',
            'phone.required' => 'Veuillez indiquer le contact du parent.',
            'level.required' => 'Veuillez choisir la classe (CM1 ou CM2).',
            'level.in' => 'La Dictée P.G.L. est réservée aux classes de CM1 et CM2.',
        ]);

        $registration = DicteeRegistration::create($validated + ['ip_address' => $request->ip()]);

        return redirect()->route('dictee.registration.show')->with('dictee_registration', [
            'name' => $registration->name,
            'prenoms' => $registration->prenoms,
            'departement' => $registration->departement,
            'commune' => $registration->commune,
            'school' => $registration->school,
            'email' => $registration->email,
            'phone' => $registration->phone,
            'level' => $registration->level,
            'date' => $registration->created_at->format('d/m/Y à H:i'),
        ]);
    }
}
