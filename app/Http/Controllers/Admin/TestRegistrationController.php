<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ExportsRegistrationsToPdf;
use App\Http\Controllers\Controller;
use App\Models\TestRegistration;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class TestRegistrationController extends Controller
{
    use ExportsRegistrationsToPdf;

    public function index()
    {
        return view('admin.test-registrations.index', [
            'registrations' => TestRegistration::latest()->paginate(20),
        ]);
    }

    public function show(TestRegistration $testRegistration)
    {
        return view('admin.test-registrations.show', ['registration' => $testRegistration]);
    }

    public function updatePayment(Request $request, TestRegistration $testRegistration)
    {
        $validated = $request->validate([
            'payment_status' => ['required', Rule::in(['en_attente', 'paye', 'rejete'])],
        ], [
            'payment_status.required' => 'Veuillez choisir un état de paiement.',
            'payment_status.in' => 'Cet état de paiement n’est pas valide.',
        ]);

        $testRegistration->update([
            'payment_status' => $validated['payment_status'],
            'paid_at' => $validated['payment_status'] === 'paye' ? now() : null,
        ]);

        return redirect()
            ->route('admin.test-registrations.show', $testRegistration)
            ->with('success', 'Le paiement a été mis à jour.');
    }

    public function export(): Response
    {
        $rows = TestRegistration::latest()->get()->map(fn (TestRegistration $registration) => [
            $registration->name,
            $registration->prenoms,
            $registration->registration_type === 'laureat' ? 'Ancien lauréat' : 'Participant',
            $registration->departement,
            $registration->commune,
            $registration->school,
            $registration->registration_type === 'laureat' ? $registration->test_year : $registration->level,
            $registration->email,
            $registration->phone,
            $registration->registration_type === 'laureat' ? 'Sans paiement' : $registration->paymentMethodLabel().' — '.$registration->paymentStatusLabel(),
            $registration->payment_reference,
            $registration->created_at->format('d/m/Y H:i'),
        ])->all();

        return $this->downloadRegistrationsPdf(
            'Inscriptions au Test TAUF',
            ['Nom', 'Prénoms', 'Type', 'Département', 'Commune', 'Établissement', 'Classe / Année', 'E-mail', 'Téléphone', 'Paiement', 'Référence', 'Date d’inscription'],
            $rows,
            'inscriptions-test-tauf-'.now()->format('Y-m-d').'.pdf',
        );
    }
}
