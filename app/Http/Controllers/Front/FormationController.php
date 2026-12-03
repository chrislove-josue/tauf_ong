<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Formation;
use Illuminate\Http\Request;

class FormationController extends Controller
{
    public function index()
    {
        return view('front.formations.index', [
            'formations' => Formation::published()->orderBy('order')->get(),
        ]);
    }

    public function show(Request $request, Formation $formation)
    {
        abort_unless($formation->status === 'publie', 404);

        if ($request->has('new')) {
            $request->session()->forget('formation_registration');
        }

        $formation->recordView();

        return view('front.formations.show', [
            'formation' => $formation,
            'others' => Formation::published()->whereKeyNot($formation->id)->orderBy('order')->take(3)->get(),
            'registration' => session('formation_registration'),
        ]);
    }
}
