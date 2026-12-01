<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Formation;

class FormationController extends Controller
{
    public function index()
    {
        return view('front.formations.index', [
            'formations' => Formation::published()->orderBy('order')->get(),
        ]);
    }

    public function show(Formation $formation)
    {
        abort_unless($formation->status === 'publie', 404);

        $formation->recordView();

        return view('front.formations.show', [
            'formation' => $formation,
            'others' => Formation::published()->whereKeyNot($formation->id)->orderBy('order')->take(3)->get(),
        ]);
    }
}
