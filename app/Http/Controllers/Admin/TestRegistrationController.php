<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuizResult;

class QuizResultController extends Controller
{
    public function index()
    {
        return view('admin.quiz-results.index', [
            'results' => QuizResult::latest()->paginate(20),
        ]);
    }

    public function show(QuizResult $quizResult)
    {
        return view('admin.quiz-results.show', ['result' => $quizResult]);
    }

    public function destroy(QuizResult $quizResult)
    {
        $quizResult->delete();

        return redirect()->route('admin.quiz-results.index')->with('success', 'Résultat supprimé.');
    }
}
