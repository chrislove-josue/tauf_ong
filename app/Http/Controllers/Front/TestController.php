<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Concerns\SendsRegistrationConfirmations;
use App\Http\Controllers\Controller;
use App\Models\TestRegistration;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TestController extends Controller
{
    use HandlesUploads, SendsRegistrationConfirmations;

    public function alumni(Request $request)
    {
        if ($request->has('new')) {
            $request->session()->forget('test_alumni_registration');
        }

        return view('front.test.alumni', [
            'registration' => session('test_alumni_registration'),
        ]);
    }

    public function storeAlumni(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'prenoms' => ['required', 'string', 'max:150'],
            'departement' => ['required', 'string', Rule::in(config('registration.departments'))],
            'commune' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'school' => ['nullable', 'string', 'max:150'],
            'level' => ['required', 'string', 'max:50', Rule::in(config('test_tauf.levels'))],
            'test_year' => ['required', 'integer', 'min:2000', 'max:'.now()->year],
            'achievement' => ['nullable', 'string', 'max:150'],
            'current_activity' => ['nullable', 'string', 'max:150'],
        ], [
            'name.required' => 'Veuillez indiquer votre nom.',
            'prenoms.required' => 'Veuillez indiquer vos prénoms.',
            'departement.required' => 'Veuillez choisir un département.',
            'commune.required' => 'Veuillez indiquer votre commune.',
            'email.required' => 'Veuillez indiquer votre adresse e-mail.',
            'email.email' => 'Veuillez saisir une adresse e-mail valide.',
            'phone.required' => 'Veuillez indiquer votre numéro de téléphone.',
            'level.required' => 'Veuillez choisir la classe suivie lors du Test TAUF.',
            'level.in' => 'Veuillez choisir une classe valide.',
            'test_year.required' => 'Veuillez indiquer l’année de participation au Test TAUF.',
        ]);

        $duplicate = TestRegistration::query()
            ->where('registration_type', 'laureat')
            ->where('name', $validated['name'])
            ->where('prenoms', $validated['prenoms'])
            ->where('test_year', $validated['test_year'])
            ->exists();

        if ($duplicate) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['test_year' => 'Cet ancien lauréat est déjà inscrit pour cette édition du Test TAUF.']);
        }

        $duplicate = TestRegistration::query()
            ->where('registration_type', 'laureat')
            ->where('name', $validated['name'])
            ->where('prenoms', $validated['prenoms'])
            ->where('test_year', $validated['test_year'])
            ->exists();

        if ($duplicate) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['test_year' => 'Cet ancien lauréat est déjà inscrit pour cette édition du Test TAUF.']);
        }

        $registration = TestRegistration::create($validated + [
            'registration_type' => 'laureat',
            'status' => 'inscrit',
            'payment_status' => 'sans_paiement',
            'amount' => null,
            'ip_address' => $request->ip(),
        ]);

        $emailSent = $this->sendRegistrationConfirmation(
            $registration->email,
            $registration->prenoms.' '.$registration->name,
            'Réseau des anciens lauréats du Test TAUF',
            [
                'Nom' => $registration->name,
                'Prénoms' => $registration->prenoms,
                'Département' => $registration->departement,
                'Commune' => $registration->commune,
                'Établissement' => $registration->school,
                'Classe suivie' => $registration->level,
                'Année du Test TAUF' => (string) $registration->test_year,
                'Distinction obtenue' => $registration->achievement,
                'Activité actuelle' => $registration->current_activity,
                'E-mail' => $registration->email,
                'Téléphone' => $registration->phone,
                'Date d’inscription' => $registration->created_at->format('d/m/Y à H:i'),
            ],
        );

        return redirect()->route('test.alumni')->with('test_alumni_registration', [
            'name' => $registration->name,
            'prenoms' => $registration->prenoms,
            'departement' => $registration->departement,
            'commune' => $registration->commune,
            'email' => $registration->email,
            'phone' => $registration->phone,
            'school' => $registration->school,
            'level' => $registration->level,
            'test_year' => $registration->test_year,
            'achievement' => $registration->achievement,
            'current_activity' => $registration->current_activity,
            'date' => $registration->created_at->format('d/m/Y à H:i'),
            'email_sent' => $emailSent,
        ]);
    }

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
            'payment_method' => ['required', Rule::in(['moov', 'mtn', 'celtiis'])],
            'payment_reference' => ['nullable', 'required_without:payment_proof', 'string', 'max:100'],
            'payment_proof' => ['nullable', 'required_without:payment_reference', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:4096'],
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
            'payment_method.required' => 'Veuillez choisir l’opérateur utilisé pour le paiement.',
            'payment_method.in' => 'Veuillez choisir un opérateur valide.',
            'payment_reference.required_without' => 'Veuillez indiquer la référence de votre paiement ou joindre une capture.',
            'payment_proof.required_without' => 'Veuillez joindre une capture de votre paiement ou indiquer la référence.',
            'payment_proof.file' => 'Le justificatif doit être un fichier valide.',
            'payment_proof.mimes' => 'Le justificatif doit être une image (JPG, PNG, WEBP) ou un PDF.',
            'payment_proof.max' => 'Le justificatif ne doit pas dépasser 4 Mo.',
        ]);

        $duplicate = TestRegistration::query()
            ->where('registration_type', 'participant')
            ->where('name', $validated['name'])
            ->where('prenoms', $validated['prenoms'])
            ->whereYear('created_at', now()->year)
            ->exists();

        if ($duplicate) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['name' => 'Cet élève est déjà inscrit au Test TAUF pour cette édition.']);
        }

        $proofPath = $this->storeFile($request->file('payment_proof'), 'uploads/payments');
        unset($validated['payment_proof']);

        $duplicate = TestRegistration::query()
            ->where('registration_type', 'laureat')
            ->where('name', $validated['name'])
            ->where('prenoms', $validated['prenoms'])
            ->where('test_year', $validated['test_year'])
            ->exists();

        if ($duplicate) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['test_year' => 'Cet ancien lauréat est déjà inscrit pour cette édition du Test TAUF.']);
        }

        $duplicate = TestRegistration::query()
            ->where('registration_type', 'laureat')
            ->where('name', $validated['name'])
            ->where('prenoms', $validated['prenoms'])
            ->where('test_year', $validated['test_year'])
            ->exists();

        if ($duplicate) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['test_year' => 'Cet ancien lauréat est déjà inscrit pour cette édition du Test TAUF.']);
        }

        $registration = TestRegistration::create($validated + [
            'payment_proof' => $proofPath,
            'payment_status' => 'en_attente',
            'amount' => config('registration.fee'),
        ]);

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
                'Moyen de paiement' => $registration->paymentMethodLabel(),
                'Référence de paiement' => $registration->payment_reference,
                'Justificatif' => $registration->payment_proof ? 'Capture ou reçu joint' : null,
                'Statut d\'inscription' => $registration->paymentStatusLabel(),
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
            'payment_method' => $registration->paymentMethodLabel(),
            'payment_reference' => $registration->payment_reference,
            'payment_proof' => filled($registration->payment_proof),
            'payment_status' => $registration->paymentStatusLabel(),
            'amount' => config('registration.fee_label'),
            'date' => $registration->created_at->format('d/m/Y à H:i'),
            'email_sent' => $emailSent,
        ]);
    }
}
