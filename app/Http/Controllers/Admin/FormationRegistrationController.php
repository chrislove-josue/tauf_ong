<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ExportsRegistrationsToPdf;
use App\Http\Controllers\Controller;
use App\Models\FormationRegistration;
use Illuminate\Http\Response;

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

    public function export(): Response
    {
        $rows = FormationRegistration::with('formation')->latest()->get()->map(fn (FormationRegistration $registration) => [
            $registration->name,
            $registration->prenoms,
            $registration->email,
            $registration->phone,
            $registration->formation?->title,
            $registration->created_at->format('d/m/Y H:i'),
        ])->all();

        return $this->downloadRegistrationsPdf(
            'Inscriptions aux formations',
            ['Nom', 'Prénoms', 'E-mail', 'Contact', 'Formation', 'Date d’inscription'],
            $rows,
            'inscriptions-formations-'.now()->format('Y-m-d').'.pdf',
        );
    }
}
