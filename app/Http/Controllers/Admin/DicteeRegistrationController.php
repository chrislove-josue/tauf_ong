<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ExportsRegistrationsToPdf;
use App\Http\Controllers\Controller;
use App\Models\DicteeRegistration;
use Illuminate\Http\Response;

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
            $registration->created_at->format('d/m/Y H:i'),
        ])->all();

        return $this->downloadRegistrationsPdf(
            'Inscriptions à la Dictée P.G.L.',
            ['Nom', 'Prénoms', 'Département', 'Commune', 'Établissement', 'Classe', 'E-mail', 'Contact du parent', 'Date d’inscription'],
            $rows,
            'inscriptions-dictee-pgl-'.now()->format('Y-m-d').'.pdf',
        );
    }
}
