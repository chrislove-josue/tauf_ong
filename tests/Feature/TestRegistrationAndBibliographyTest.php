<?php

namespace Tests\Feature;

use App\Models\Program;
use App\Models\QuizResult;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuizAndBibliographyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_bibliography_page_renders(): void
    {
        $this->get(route('bibliography'))
            ->assertOk()
            ->assertSee('Bibliographie du président');
    }

    public function test_quiz_page_renders(): void
    {
        $this->get(route('quiz.show'))
            ->assertOk()
            ->assertSee(config('quiz.questions.0.question'));
    }

    public function test_quiz_result_is_saved_and_displayed(): void
    {
        $questions = config('quiz.questions');
        $answers = collect($questions)->mapWithKeys(fn (array $q, int $i) => [$i => $q['answer']])->all();

        $this->post(route('quiz.store'), [
            'name' => 'Jean Test',
            'email' => 'jean@example.com',
            'answers' => $answers,
        ])->assertRedirect(route('quiz.show'));

        $this->assertDatabaseHas('quiz_results', [
            'name' => 'Jean Test',
            'email' => 'jean@example.com',
            'score' => count($questions),
            'total' => count($questions),
        ]);

        $this->get(route('quiz.show'))
            ->assertOk()
            ->assertSee('Excellent !')
            ->assertSee(count($questions).' / '.count($questions));
    }

    public function test_quiz_requires_all_answers(): void
    {
        $this->post(route('quiz.store'), [
            'name' => 'Jean Test',
            'email' => 'jean@example.com',
            'answers' => [],
        ])->assertSessionHasErrors('answers.0');
    }

    public function test_admin_can_see_quiz_results(): void
    {
        $admin = User::where('email', 'admin@ongtauf.org')->firstOrFail();

        $result = QuizResult::create([
            'name' => 'Jean Test',
            'email' => 'jean@example.com',
            'score' => 4,
            'total' => 5,
            'answers' => [],
        ]);

        $this->actingAs($admin)
            ->get(route('admin.quiz-results.index'))
            ->assertOk()
            ->assertSee('Jean Test');

        $this->get(route('admin.quiz-results.show', $result))
            ->assertOk()
            ->assertSee('Jean Test');
    }

    public function test_dictee_program_uses_dedicated_page(): void
    {
        $this->get('/programmes/dictee-pgl-benin')
            ->assertRedirect(route('dictee'));

        $this->get(route('programs.index'))
            ->assertOk()
            ->assertSee('href="'.route('dictee').'"', false);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="'.route('dictee').'"', false);
    }

    public function test_eloquence_program_was_replaced(): void
    {
        $this->assertDatabaseMissing('programs', ['slug' => 'concours-deloquence']);

        $this->get('/programmes/concours-deloquence')
            ->assertRedirect('/programmes/concours-idees-entrepreneuriales');

        $program = Program::where('slug', 'concours-idees-entrepreneuriales')->firstOrFail();

        $this->get(route('programs.show', $program))
            ->assertOk()
            ->assertSee('Concours d’idées entrepreneuriales');
    }
}
