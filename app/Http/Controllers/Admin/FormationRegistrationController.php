<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ExportsRegistrationsToPdf;
use App\Http\Controllers\Controller;
use App\Models\FormationRegistration;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class FormationRegistrationController extends Controller
{
    use ExportsRegistrationsToPdf;

    public function index()
    {
        return view('admin.formation-registrations.index', [
            'registrations' => FormationRegistration::with('formation')->latest()->paginate(20),
        ]);
    }

    public function show(FormationRegistration $formationRegistration)
    {
        return view('admin.formation-registrations.show', ['registration' => $formationRegistration]);
    }

    public function updatePayment(Request $request, FormationRegistration $formationRegistration)
    {
        $validated = $request->validate([
            'payment_status' => ['required', Rule::in(['en_attente', 'paye', 'rejete'])],
        ], [
            'payment_status.required' => 'Veuillez choisir un état de paiement.',
            'payment_status.in' => 'Cet état de paiement n’est pas valide.',
        ]);

        $formationRegistration->update([
            'payment_status' => $validated['payment_status'],
            'paid_at' => $validated['payment_status'] === 'paye' ? now() : null,
        ]);

        return redirect()
            ->route('admin.formation-registrations.show', $formationRegistration)
            ->with('success', 'Le paiement a été mis à jour.');
    }

    public function export(): Response
    {
        $rows = FormationRegistration::with('formation')->latest()->get()->map(fn (FormationRegistration $registration) => [
            $registration->name,
            $registration->prenoms,
            $registration->email,
            $registration->phone,
            $registration->formation?->title,
            $registration->paymentMethodLabel().' — '.$registration->paymentStatusLabel(),
            $registration->payment_reference,
            $registration->created_at->format('d/m/Y H:i'),
        ])->all();

        return $this->downloadRegistrationsPdf(
            'Inscriptions aux formations',
            ['Nom', 'Prénoms', 'E-mail', 'Contact', 'Formation', 'Paiement', 'Référence', 'Date d’inscription'],
            $rows,
            'inscriptions-formations-'.now()->format('Y-m-d').'.pdf',
        );
    }
}
