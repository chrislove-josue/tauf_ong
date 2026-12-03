<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FormationRegistration;

class FormationRegistrationController extends Controller
{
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

    public function destroy(FormationRegistration $formationRegistration)
    {
        $formationRegistration->delete();

        return redirect()->route('admin.formation-registrations.index')->with('success', 'Inscription supprimée.');
    }
}
