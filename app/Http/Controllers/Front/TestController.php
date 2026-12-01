<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\TestRegistration;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TestController extends Controller
{
    public function show(Request $request)
    {
        if ($request->has('new')) {
            $request->session()->forget('test_registration');
        }

        return view('front.test.index', [
            'registration' => session('test_registration'),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'school' => ['nullable', 'string', 'max:150'],
            'level' => ['nullable', 'string', 'max:50', Rule::in(config('test_tauf.levels'))],
        ], [
            'name.required' => 'Veuillez indiquer votre nom.',
            'email.required' => 'Veuillez indiquer votre adresse e-mail.',
            'email.email' => 'Veuillez saisir une adresse e-mail valide.',
            'level.in' => 'Veuillez choisir un niveau valide.',
        ]);

        $registration = TestRegistration::create($validated + ['ip_address' => $request->ip()]);

        return redirect()->route('test.show')->with('test_registration', [
            'name' => $registration->name,
            'email' => $registration->email,
            'phone' => $registration->phone,
            'school' => $registration->school,
            'level' => $registration->level,
            'date' => $registration->created_at->format('d/m/Y à H:i'),
        ]);
    }
}
