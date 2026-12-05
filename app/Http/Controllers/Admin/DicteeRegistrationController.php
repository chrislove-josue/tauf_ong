<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ExportsRegistrationsToPdf;
use App\Http\Controllers\Controller;
use App\Models\DicteeRegistration;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class DicteeRegistrationController extends Controller
{
    use ExportsRegistrationsToPdf;

    public function index()
    {
        return view('admin.dictee-registrations.index', [
            'registrations' => DicteeRegistration::latest()->paginate(20),
        ]);
    }

    public function show(DicteeRegistration $dicteeRegistration)
    {
        return view('admin.dictee-registrations.show', ['registration' => $dicteeRegistration]);
    }

    public function updatePayment(Request $request, DicteeRegistration $dicteeRegistration)
    {
        $validated = $request->validate([
            'payment_status' => ['required', Rule::in(['en_attente', 'paye', 'rejete'])],
        ], [
            'payment_status.required' => 'Veuillez choisir un état de paiement.',
            'payment_status.in' => 'Cet état de paiement n’est pas valide.',
        ]);

        $dicteeRegistration->update([
            'payment_status' => $validated['payment_status'],
            'paid_at' => $validated['payment_status'] === 'paye' ? now() : null,
        ]);

        return redirect()
            ->route('admin.dictee-registrations.show', $dicteeRegistration)
            ->with('success', 'Le paiement a été mis à jour.');
    }

    public function export(): Response
    {
        $rows = DicteeRegistration::latest()->get()->map(fn (DicteeRegistration $registration) => [
            $registration->name,
            $registration->prenoms,
            $registration->departement,
            $registration->commune,
            $registration->school,
            $registration->level,
            $registration->email,
            $registration->phone,
            $registration->paymentMethodLabel().' — '.$registration->paymentStatusLabel(),
            $registration->payment_reference,
            $registration->created_at->format('d/m/Y H:i'),
        ])->all();

        return $this->downloadRegistrationsPdf(
            'Inscriptions à la Dictée P.G.L.',
            ['Nom', 'Prénoms', 'Département', 'Commune', 'Établissement', 'Classe', 'E-mail', 'Contact du parent', 'Paiement', 'Référence', 'Date d’inscription'],
            $rows,
            'inscriptions-dictee-pgl-'.now()->format('Y-m-d').'.pdf',
        );
    }
}
