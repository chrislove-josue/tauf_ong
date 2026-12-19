<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Concerns\SendsRegistrationConfirmations;
use App\Http\Controllers\Controller;
use App\Models\Formation;
use App\Models\FormationRegistration;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FormationRegistrationController extends Controller
{
    use HandlesUploads, SendsRegistrationConfirmations;

    public function store(Request $request, Formation $formation)
    {
        abort_unless($formation->status === 'publie', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'prenoms' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'payment_method' => ['required', Rule::in(['moov', 'mtn', 'celtiis'])],
            'payment_reference' => ['nullable', 'required_without:payment_proof', 'string', 'max:100'],
            'payment_proof' => ['nullable', 'required_without:payment_reference', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:4096'],
        ], [
            'name.required' => 'Veuillez indiquer votre nom.',
            'prenoms.required' => 'Veuillez indiquer vos prénoms.',
            'email.required' => 'Veuillez indiquer votre adresse e-mail.',
            'email.email' => 'Veuillez saisir une adresse e-mail valide.',
            'phone.required' => 'Veuillez indiquer votre contact.',
            'payment_method.required' => 'Veuillez choisir l’opérateur utilisé pour le paiement.',
            'payment_method.in' => 'Veuillez choisir un opérateur valide.',
            'payment_reference.required_without' => 'Veuillez indiquer la référence de votre paiement ou joindre une capture.',
            'payment_proof.required_without' => 'Veuillez joindre une capture de votre paiement ou indiquer la référence.',
            'payment_proof.file' => 'Le justificatif doit être un fichier valide.',
            'payment_proof.mimes' => 'Le justificatif doit être une image (JPG, PNG, WEBP) ou un PDF.',
            'payment_proof.max' => 'Le justificatif ne doit pas dépasser 4 Mo.',
        ]);

        $duplicate = FormationRegistration::query()
            ->where('formation_id', $formation->id)
            ->where('name', $validated['name'])
            ->where('prenoms', $validated['prenoms'])
            ->exists();

        if ($duplicate) {
            return redirect()
                ->back()
                ->withInput()
                ->with('duplicate_message', 'Vous êtes déjà inscrit(e) à cette formation : '
                    .trim($validated['prenoms'].' '.$validated['name']).'.');
        }

        $proofPath = $this->storeFile($request->file('payment_proof'), 'uploads/payments');
        unset($validated['payment_proof']);

        $registration = FormationRegistration::create($validated + [
            'formation_id' => $formation->id,
            'payment_proof' => $proofPath,
            'payment_status' => 'en_attente',
            'amount' => config('registration.fee'),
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
                'Moyen de paiement' => $registration->paymentMethodLabel(),
                'Référence de paiement' => $registration->payment_reference,
                'Justificatif' => $registration->payment_proof ? 'Capture ou reçu joint' : null,
                'Statut d\'inscription' => $registration->paymentStatusLabel(),
                'Date d’inscription' => $registration->created_at->format('d/m/Y à H:i'),
            ],
        );

        return redirect()->route('formations.show', $formation)->with('formation_registration', [
            'name' => $registration->name,
            'prenoms' => $registration->prenoms,
            'email' => $registration->email,
            'phone' => $registration->phone,
            'formation' => $formation->title,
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
