<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function index()
    {
        return view('front.programs.index', [
            'programs' => Program::published()->orderBy('order')->get(),
        ]);
    }

    public function dictee(Request $request)
    {
        if ($request->has('new')) {
            $request->session()->forget('dictee_registration');
        }

        return view('front.dictee.index', [
            'registration' => session('dictee_registration'),
        ]);
    }

    public function show(Program $program)
    {
        abort_unless($program->status === 'publie', 404);

        $program->recordView();

        return view('front.programs.show', [
            'program' => $program,
            'others' => Program::published()->whereKeyNot($program->id)->orderBy('order')->take(3)->get(),
        ]);
    }
}
