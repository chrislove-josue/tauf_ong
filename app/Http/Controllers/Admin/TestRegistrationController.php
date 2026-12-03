<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ExportsRegistrationsToPdf;
use App\Http\Controllers\Controller;
use App\Models\TestRegistration;
use Illuminate\Http\Response;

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

    public function export(): Response
    {
        $rows = TestRegistration::latest()->get()->map(fn (TestRegistration $registration) => [
            $registration->name,
            $registration->prenoms,
            $registration->departement,
            $registration->commune,
            $registration->school,
            $registration->level,
            $registration->email,
            $registration->phone,
            $registration->created_at->format('d/m/Y H:i'),
        ])->all();

        return $this->downloadRegistrationsPdf(
            'Inscriptions au Test TAUF',
            ['Nom', 'Prénoms', 'Département', 'Commune', 'Établissement', 'Classe', 'E-mail', 'Contact du parent', 'Date d’inscription'],
            $rows,
            'inscriptions-test-tauf-'.now()->format('Y-m-d').'.pdf',
        );
    }
}
