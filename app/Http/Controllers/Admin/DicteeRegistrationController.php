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

    public function index(Request $request)
    {
        $query = DicteeRegistration::query()->latest();

        if ($request->filled('year')) {
            $query->whereYear('created_at', (int) $request->integer('year'));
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

        $years = DicteeRegistration::query()
            ->selectRaw($yearExpr.' as year')
            ->whereNotNull('created_at')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        return view('admin.dictee-registrations.index', [
            'registrations' => $query->paginate(20)->withQueryString(),
            'years' => $years,
            'filters' => $request->only(['year', 'payment_status', 'q']),
        ]);
    }

    public function show(DicteeRegistration $dicteeRegistration)
    {
        return view('admin.dictee-registrations.show', ['registration' => $dicteeRegistration]);
    }

    public function destroy(DicteeRegistration $dicteeRegistration)
    {
        $dicteeRegistration->delete();

        return redirect()
            ->route('admin.dictee-registrations.index')
            ->with('success', 'L’inscription a été supprimée.');
    }

    public function updatePayment(Request $request, DicteeRegistration $dicteeRegistration)
    {
        $validated = $request->validate([
            'payment_status' => ['required', Rule::in(['en_attente', 'paye', 'rejete'])],
        ], [
            'payment_status.required' => 'Veuillez choisir un état de paiement.',
            'payment_status.in' => "Cet état de paiement n'est pas valide.",
        ]);

        $dicteeRegistration->update([
            'payment_status' => $validated['payment_status'],
            'paid_at' => $validated['payment_status'] === 'paye' ? now() : null,
        ]);

        return redirect()
            ->route('admin.dictee-registrations.show', $dicteeRegistration)
            ->with('success', 'Le paiement a été mis à jour.');
    }

    public function export(Request $request): Response
    {
        $query = DicteeRegistration::query()->latest();
        if ($request->filled('year')) {
            $query->whereYear('created_at', (int) $request->integer('year'));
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

        $rows = $query->get()->map(fn (DicteeRegistration $registration) => [
            $registration->name,
            $registration->prenoms,
            $registration->departement,
            $registration->commune,
            $registration->school,
            $registration->level,
            $registration->email,
            $registration->phone,
            $registration->paymentMethodLabel().' - '.$registration->paymentStatusLabel(),
            $registration->payment_reference,
            $registration->created_at->format('d/m/Y H:i'),
        ])->all();

        $suffix = $request->filled('year') ? '-'.$request->integer('year') : '';

        return $this->downloadRegistrationsPdf(
            "Inscriptions à la Dictée P.G.L." . ($request->filled('year') ? ' ('.$request->integer('year').')' : ''),
            ['Nom', 'Prénoms', 'Département', 'Commune', 'Établissement', 'Classe', 'E-mail', 'Contact du parent', 'Paiement', 'Référence', "Date d'inscription"],
            $rows,
            'inscriptions-dictee-pgl'.$suffix.'-'.now()->format('Y-m-d').'.pdf',
        );
    }
}