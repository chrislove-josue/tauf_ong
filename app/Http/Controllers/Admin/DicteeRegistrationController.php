<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DicteeRegistration;

class DicteeRegistrationController extends Controller
{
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

    public function destroy(DicteeRegistration $dicteeRegistration)
    {
        $dicteeRegistration->delete();

        return redirect()->route('admin.dictee-registrations.index')->with('success', 'Inscription supprimée.');
    }
}
