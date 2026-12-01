<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\QuizResult;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function show()
    {
        return view('front.quiz.index', [
            'questions' => config('quiz.questions'),
            'result' => session('quiz_result'),
        ]);
    }

    public function store(Request $request)
    {
        $questions = config('quiz.questions');

        $rules = [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
        ];

        foreach ($questions as $index => $question) {
            $rules["answers.{$index}"] = ['required', 'integer', 'in:'.implode(',', array_keys($question['options']))];
        }

        $validated = $request->validate($rules, [
            'name.required' => 'Veuillez indiquer votre nom.',
            'email.required' => 'Veuillez indiquer votre adresse e-mail.',
            'email.email' => 'Veuillez saisir une adresse e-mail valide.',
            'answers.*.required' => 'Veuillez répondre à toutes les questions.',
        ]);

        $score = 0;
        $details = [];

        foreach ($questions as $index => $question) {
            $chosen = (int) $validated['answers'][$index];
            $correct = $chosen === (int) $question['answer'];

            if ($correct) {
                $score++;
            }

            $details[] = [
                'question' => $question['question'],
                'chosen' => $question['options'][$chosen] ?? null,
                'correct' => $correct,
                'correct_answer' => $question['options'][$question['answer']],
                'explanation' => $question['explanation'],
            ];
        }

        $total = count($questions);
        $percentage = (int) round($score / $total * 100);
        $level = collect(config('quiz.levels'))->first(fn (array $item) => $percentage >= $item['min'])
            ?? collect(config('quiz.levels'))->last();

        QuizResult::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'score' => $score,
            'total' => $total,
            'answers' => $details,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('quiz.show')->with('quiz_result', [
            'name' => $validated['name'],
            'score' => $score,
            'total' => $total,
            'percentage' => $percentage,
            'level' => $level,
            'details' => $details,
        ]);
    }
}
