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

    public function index(Request $request)
    {
        $query = TestRegistration::query()->latest();

        if ($request->filled('year')) {
            $query->whereYear('created_at', (int) $request->integer('year'));
        }

        if ($request->filled('type')) {
            $query->where('registration_type', $request->string('type'));
        }

        if ($request->filled('test_year')) {
            $query->where('test_year', (int) $request->integer('test_year'));
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->string('payment_status'));
        }

        if ($request->filled('q')) {
            $q = trim((string) $request->string('q'));
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('prenoms', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%")
                    ->orWhere('school', 'like', "%{$q}%");
            });
        }

        $yearExpr = \DB::connection()->getDriverName() === 'sqlite'
            ? "strftime('%Y', created_at)"
            : "YEAR(created_at)";

        $years = TestRegistration::query()
            ->selectRaw($yearExpr.' as year')
            ->whereNotNull('created_at')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        $testYears = TestRegistration::query()
            ->where('registration_type', 'laureat')
            ->whereNotNull('test_year')
            ->distinct()
            ->orderByDesc('test_year')
            ->pluck('test_year');

        return view('admin.test-registrations.index', [
            'registrations' => $query->paginate(20)->withQueryString(),
            'years' => $years,
            'testYears' => $testYears,
            'filters' => $request->only(['year', 'type', 'test_year', 'payment_status', 'q']),
        ]);
    }

    public function show(TestRegistration $testRegistration)
    {
        return view('admin.test-registrations.show', ['registration' => $testRegistration]);
    }

    public function destroy(TestRegistration $testRegistration)
    {
        $testRegistration->delete();

        return redirect()
            ->route('admin.test-registrations.index')
            ->with('success', 'L’inscription a été supprimée.');
    }

    public function updatePayment(Request $request, TestRegistration $testRegistration)
    {
        $validated = $request->validate([
            'payment_status' => ['required', Rule::in(['en_attente', 'paye', 'rejete'])],
        ], [
            'payment_status.required' => 'Veuillez choisir un état de paiement.',
            'payment_status.in' => "Cet état de paiement n'est pas valide.",
        ]);

        $testRegistration->update([
            'payment_status' => $validated['payment_status'],
            'paid_at' => $validated['payment_status'] === 'paye' ? now() : null,
        ]);

        return redirect()
            ->route('admin.test-registrations.show', $testRegistration)
            ->with('success', 'Le paiement a été mis à jour.');
    }

    public function export(Request $request): Response
    {
        $query = TestRegistration::query()->latest();
        if ($request->filled('year')) {
            $query->whereYear('created_at', (int) $request->integer('year'));
        }
        if ($request->filled('type')) {
            $query->where('registration_type', $request->string('type'));
        }
        if ($request->filled('test_year')) {
            $query->where('test_year', (int) $request->integer('test_year'));
        }
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->string('payment_status'));
        }
        if ($request->filled('q')) {
            $q = trim((string) $request->string('q'));
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('prenoms', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%")
                    ->orWhere('school', 'like', "%{$q}%");
            });
        }

        $rows = $query->get()->map(fn (TestRegistration $registration) => [
            $registration->name,
            $registration->prenoms,
            $registration->registration_type === 'laureat' ? 'Ancien lauréat' : 'Participant',
            $registration->departement,
            $registration->commune,
            $registration->school,
            $registration->registration_type === 'laureat' ? $registration->test_year : $registration->level,
            $registration->email,
            $registration->phone,
            $registration->registration_type === 'laureat' ? 'Sans paiement' : $registration->paymentMethodLabel().' - '.$registration->paymentStatusLabel(),
            $registration->payment_reference,
            $registration->created_at->format('d/m/Y H:i'),
        ])->all();

        $parts = [];
        if ($request->filled('year')) $parts[] = 'inscrits-'.$request->integer('year');
        if ($request->filled('type')) $parts[] = $request->string('type') === 'laureat' ? 'laureats' : 'participants';
        if ($request->filled('test_year')) $parts[] = 'edition-'.$request->integer('test_year');
        $suffix = $parts ? '-'.implode('-', $parts) : '';

        $label = 'Inscriptions au Test TAUF';
        if ($request->filled('type')) $label .= $request->string('type') === 'laureat' ? ' - Anciens lauréats' : ' - Participants';
        if ($request->filled('test_year')) $label .= ' (édition '.$request->integer('test_year').')';
        elseif ($request->filled('year')) $label .= ' (inscriptions '.$request->integer('year').')';

        return $this->downloadRegistrationsPdf(
            $label,
            ['Nom', 'Prénoms', 'Type', 'Département', 'Commune', 'Établissement', 'Classe / Année', 'E-mail', 'Téléphone', 'Paiement', 'Référence', "Date d'inscription"],
            $rows,
            'inscriptions-test-tauf'.$suffix.'-'.now()->format('Y-m-d').'.pdf',
        );
    }
}