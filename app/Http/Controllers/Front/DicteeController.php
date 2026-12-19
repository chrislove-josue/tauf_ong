<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Concerns\SendsRegistrationConfirmations;
use App\Http\Controllers\Controller;
use App\Models\DicteeRegistration;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DicteeController extends Controller
{
    use HandlesUploads, SendsRegistrationConfirmations;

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
            'payment_method' => ['required', Rule::in(['moov', 'mtn', 'celtiis'])],
            'payment_reference' => ['nullable', 'required_without:payment_proof', 'string', 'max:100'],
            'payment_proof' => ['nullable', 'required_without:payment_reference', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:4096'],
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
            'payment_method.required' => 'Veuillez choisir l’opérateur utilisé pour le paiement.',
            'payment_method.in' => 'Veuillez choisir un opérateur valide.',
            'payment_reference.required_without' => 'Veuillez indiquer la référence de votre paiement ou joindre une capture.',
            'payment_proof.required_without' => 'Veuillez joindre une capture de votre paiement ou indiquer la référence.',
            'payment_proof.file' => 'Le justificatif doit être un fichier valide.',
            'payment_proof.mimes' => 'Le justificatif doit être une image (JPG, PNG, WEBP) ou un PDF.',
            'payment_proof.max' => 'Le justificatif ne doit pas dépasser 4 Mo.',
        ]);

        // Un même élève ne peut s'inscrire qu'une fois pour l'édition en cours.
        $duplicate = DicteeRegistration::query()
            ->where('name', $validated['name'])
            ->where('prenoms', $validated['prenoms'])
            ->whereYear('created_at', now()->year)
            ->exists();

        if ($duplicate) {
            return redirect()
                ->back()
                ->withInput()
                ->with('duplicate_message', 'Cet élève est déjà inscrit à la Dictée P.G.L. pour cette édition : '
                    .trim($validated['prenoms'].' '.$validated['name']).'.');
        }

        $proofPath = $this->storeFile($request->file('payment_proof'), 'uploads/payments');
        unset($validated['payment_proof']);

        $registration = DicteeRegistration::create($validated + [
            'payment_proof' => $proofPath,
            'payment_status' => 'en_attente',
            'amount' => config('registration.fee'),
        ]);

        $emailSent = $this->sendRegistrationConfirmation(
            $registration->email,
            $registration->prenoms.' '.$registration->name,
            'Dictée P.G.L.',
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

        return redirect()->route('dictee')->with('dictee_registration', [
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
