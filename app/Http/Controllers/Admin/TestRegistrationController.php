<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TestRegistration;

class TestRegistrationController extends Controller
{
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

    public function destroy(TestRegistration $testRegistration)
    {
        $testRegistration->delete();

        return redirect()->route('admin.test-registrations.index')->with('success', 'Inscription supprimée.');
    }
}
