<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ExportsRegistrationsToPdf;
use App\Http\Controllers\Controller;
use App\Models\Formation;
use App\Models\FormationRegistration;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class FormationRegistrationController extends Controller
{
    use ExportsRegistrationsToPdf;

    public function index(Request $request)
    {
        $query = FormationRegistration::with('formation')->latest();

        if ($request->filled('year')) {
            $query->whereYear('created_at', (int) $request->integer('year'));
        }

        if ($request->filled('formation_id')) {
            $query->where('formation_id', (int) $request->integer('formation_id'));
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
                    ->orWhere('phone', 'like', "%{$q}%");
            });
        }

        $yearExpr = \DB::connection()->getDriverName() === 'sqlite'
            ? "strftime('%Y', created_at)"
            : "YEAR(created_at)";

        $years = FormationRegistration::query()
            ->selectRaw($yearExpr.' as year')
            ->whereNotNull('created_at')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        return view('admin.formation-registrations.index', [
            'registrations' => $query->paginate(20)->withQueryString(),
            'years' => $years,
            'formations' => Formation::orderBy('title')->get(['id', 'title']),
            'filters' => $request->only(['year', 'formation_id', 'payment_status', 'q']),
        ]);
    }

    public function show(FormationRegistration $formationRegistration)
    {
        return view('admin.formation-registrations.show', ['registration' => $formationRegistration]);
    }

    public function destroy(FormationRegistration $formationRegistration)
    {
        $formationRegistration->delete();

        return redirect()
            ->route('admin.formation-registrations.index')
            ->with('success', 'L’inscription a été supprimée.');
    }

    public function updatePayment(Request $request, FormationRegistration $formationRegistration)
    {
        $validated = $request->validate([
            'payment_status' => ['required', Rule::in(['en_attente', 'paye', 'rejete'])],
        ], [
            'payment_status.required' => 'Veuillez choisir un état de paiement.',
            'payment_status.in' => "Cet état de paiement n'est pas valide.",
        ]);

        $formationRegistration->update([
            'payment_status' => $validated['payment_status'],
            'paid_at' => $validated['payment_status'] === 'paye' ? now() : null,
        ]);

        return redirect()
            ->route('admin.formation-registrations.show', $formationRegistration)
            ->with('success', 'Le paiement a été mis à jour.');
    }

    public function export(Request $request): Response
    {
        $query = FormationRegistration::with('formation')->latest();
        if ($request->filled('year')) {
            $query->whereYear('created_at', (int) $request->integer('year'));
        }
        if ($request->filled('formation_id')) {
            $query->where('formation_id', (int) $request->integer('formation_id'));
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
                    ->orWhere('phone', 'like', "%{$q}%");
            });
        }

        $rows = $query->get()->map(fn (FormationRegistration $registration) => [
            $registration->name,
            $registration->prenoms,
            $registration->email,
            $registration->phone,
            $registration->formation?->title,
            $registration->paymentMethodLabel().' - '.$registration->paymentStatusLabel(),
            $registration->payment_reference,
            $registration->created_at->format('d/m/Y H:i'),
        ])->all();

        $suffix = $request->filled('year') ? '-'.$request->integer('year') : '';

        return $this->downloadRegistrationsPdf(
            "Inscriptions aux formations" . ($request->filled('year') ? ' ('.$request->integer('year').')' : ''),
            ['Nom', 'Prénoms', 'E-mail', 'Contact', 'Formation', 'Paiement', 'Référence', "Date d'inscription"],
            $rows,
            'inscriptions-formations'.$suffix.'-'.now()->format('Y-m-d').'.pdf',
        );
    }
}