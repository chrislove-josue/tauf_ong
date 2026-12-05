<?php

namespace Tests\Feature;

use App\Mail\RegistrationConfirmation;
use App\Models\Program;
use App\Models\TestRegistration;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class TestRegistrationAndBibliographyTest extends TestCase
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
            ->assertSee('Bibliographie de Narcisse SAMBIENI')
            ->assertSee('mailto:narcissesambieni@gmail.com', false)
            ->assertSee('Mot d’encouragement');

        $this->get('/bibliographie-du-president')
            ->assertRedirect('/bibliographie');

        $this->get('/pages/bibliographie-du-president')
            ->assertRedirect('/bibliographie');
    }

    public function test_test_tauf_page_is_registration_only(): void
    {
        $this->get(route('test.show'))
            ->assertOk()
            ->assertSee('Inscription au Test TAUF')
            ->assertSee('Renseignez vos informations')
            ->assertDontSee('Question 1')
            ->assertDontSee('Voir mon résultat')
            ->assertSee('Paiement des frais d’inscription')
            ->assertSee('01 95 06 78 43')
            ->assertSee('01 67 90 39 86')
            ->assertSee('01 48 90 97 43')
            ->assertSee('Référence de transaction');
    }

    public function test_registration_is_saved_and_confirmed(): void
    {
        Mail::fake();

        $this->post(route('test.store'), [
            'name' => 'Jean Test',
            'prenoms' => 'Jean Claude',
            'departement' => 'Donga',
            'commune' => 'Djougou',
            'school' => 'École Claire',
            'email' => 'jean@example.com',
            'phone' => '0123456789',
            'level' => '3e',
            'payment_method' => 'celtiis',
            'payment_reference' => 'TS-45678',
        ])->assertRedirect(route('test.show'));

        Mail::assertSent(RegistrationConfirmation::class, fn (RegistrationConfirmation $mail) => $mail->hasTo('jean@example.com')
            && str_contains($mail->envelope()->subject, 'Test TAUF'));
        $this->assertDatabaseHas('test_registrations', [
            'name' => 'Jean Test',
            'prenoms' => 'Jean Claude',
            'departement' => 'Donga',
            'commune' => 'Djougou',
            'school' => 'École Claire',
            'email' => 'jean@example.com',
            'phone' => '0123456789',
            'level' => '3e',
            'status' => 'inscrit',
            'payment_method' => 'celtiis',
            'payment_reference' => 'TS-45678',
            'payment_status' => 'en_attente',
            'amount' => config('registration.fee'),
        ]);

        $this->get(route('test.show'))
            ->assertOk()
            ->assertSee('Votre inscription est enregistrée')
            ->assertSee('Un e-mail de confirmation a été envoyé à jean@example.com')
            ->assertSee('Jean Claude')
            ->assertSee('Donga')
            ->assertSee('Contact du parent')
            ->assertSee('Paiement des frais d’inscription')
            ->assertSee('01 95 06 78 43')
            ->assertSee('01 67 90 39 86')
            ->assertSee('01 48 90 97 43')
            ->assertSee('TS-45678');
    }

    public function test_registration_accepts_a_payment_proof_without_reference(): void
    {
        Mail::fake();
        Storage::fake('public');

        $this->post(route('test.store'), [
            'name' => 'Jean Test',
            'prenoms' => 'Jean Claude',
            'departement' => 'Donga',
            'commune' => 'Djougou',
            'school' => 'École Claire',
            'email' => 'jean@example.com',
            'phone' => '0123456789',
            'level' => '3e',
            'payment_method' => 'celtiis',
            'payment_proof' => UploadedFile::fake()->image('recu.jpg'),
        ])->assertRedirect(route('test.show'));

        $registration = TestRegistration::firstOrFail();

        $this->assertNull($registration->payment_reference);
        $this->assertNotNull($registration->payment_proof);
        Storage::disk('public')->assertExists($registration->payment_proof);

        $this->get(route('test.show'))
            ->assertOk()
            ->assertSee('Capture ou reçu joint');
    }

    public function test_registration_is_saved_when_confirmation_email_fails(): void
    {
        Mail::shouldReceive('to')->once()->andThrow(new RuntimeException('SMTP indisponible'));

        $this->post(route('test.store'), [
            'name' => 'Jean Test',
            'prenoms' => 'Jean Claude',
            'departement' => 'Donga',
            'commune' => 'Djougou',
            'school' => 'École Claire',
            'email' => 'jean@example.com',
            'phone' => '0123456789',
            'level' => '3e',
            'payment_method' => 'celtiis',
            'payment_reference' => 'TS-45678',
        ])->assertRedirect(route('test.show'));

        $this->assertDatabaseHas('test_registrations', ['email' => 'jean@example.com']);

        $this->get(route('test.show'))
            ->assertOk()
            ->assertSee('L’e-mail de confirmation n’a pas pu être envoyé');
    }

    public function test_alumni_page_can_register_without_payment(): void
    {
        Mail::fake();

        $this->get(route('test.alumni'))
            ->assertOk()
            ->assertSee('Anciens lauréats du Test TAUF')
            ->assertSee('Renseignez votre parcours');

        $this->post(route('test.alumni.store'), [
            'name' => 'Sossou',
            'prenoms' => 'Aline',
            'departement' => 'Donga',
            'commune' => 'Djougou',
            'school' => 'Collège Moderne',
            'level' => '3e',
            'test_year' => 2023,
            'achievement' => 'Lauréate départementale',
            'current_activity' => 'Étudiante en sciences',
            'email' => 'aline@example.com',
            'phone' => '0198765432',
        ])->assertRedirect(route('test.alumni'));

        $this->assertDatabaseHas('test_registrations', [
            'name' => 'Sossou',
            'prenoms' => 'Aline',
            'registration_type' => 'laureat',
            'test_year' => 2023,
            'level' => '3e',
            'achievement' => 'Lauréate départementale',
            'email' => 'aline@example.com',
            'payment_status' => 'sans_paiement',
        ]);

        $this->get(route('test.alumni'))
            ->assertOk()
            ->assertSee('Votre inscription est enregistrée')
            ->assertSee('Aline Sossou')
            ->assertSee('3e')
            ->assertSee('Lauréate départementale');
    }

    public function test_registration_requires_name_email_and_valid_level(): void
    {
        $this->post(route('test.store'), [
            'level' => 'Inconnu',
        ])->assertSessionHasErrors(['name', 'prenoms', 'departement', 'commune', 'school', 'email', 'phone', 'level', 'payment_method', 'payment_reference', 'payment_proof']);
    }

    public function test_admin_can_see_registrations(): void
    {
        $admin = User::where('email', 'admin@ongtauf.org')->firstOrFail();

        $registration = TestRegistration::create([
            'name' => 'Jean Test',
            'prenoms' => 'Jean Claude',
            'departement' => 'Donga',
            'commune' => 'Djougou',
            'school' => 'École Claire',
            'email' => 'jean@example.com',
            'phone' => '0123456789',
            'level' => '3e',
        ]);

        $this->assertFalse(Route::has('admin.test-registrations.destroy'));
        $this->assertFalse(Route::has('admin.test-registrations.edit'));

        $this->actingAs($admin)
            ->get(route('admin.test-registrations.index'))
            ->assertOk()
            ->assertSee('Jean Test')
            ->assertSee('Inscriptions au Test TAUF')
            ->assertSee('Exporter en PDF')
            ->assertDontSee('Supprimer cette inscription');

        $this->get(route('admin.test-registrations.show', $registration))
            ->assertOk()
            ->assertSee('Jean Claude')
            ->assertSee('Donga')
            ->assertSee('Contact du parent')
            ->assertSee('Paiement')
            ->assertSee('En attente')
            ->assertDontSee('Supprimer cette inscription')
            ->assertDontSee('Statut')
            ->assertDontSee('Adresse IP');
    }

    public function test_admin_can_validate_a_test_payment(): void
    {
        $admin = User::where('email', 'admin@ongtauf.org')->firstOrFail();

        $registration = TestRegistration::create([
            'name' => 'Jean Test',
            'prenoms' => 'Jean Claude',
            'departement' => 'Donga',
            'commune' => 'Djougou',
            'school' => 'École Claire',
            'email' => 'jean@example.com',
            'phone' => '0123456789',
            'level' => '3e',
            'payment_method' => 'celtiis',
            'payment_reference' => 'TS-45678',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.test-registrations.payment', $registration), ['payment_status' => 'paye'])
            ->assertRedirect(route('admin.test-registrations.show', $registration));

        $registration->refresh();

        $this->assertSame('paye', $registration->payment_status);
        $this->assertNotNull($registration->paid_at);
    }

    public function test_admin_sees_payment_proof_preview(): void
    {
        $admin = User::where('email', 'admin@ongtauf.org')->firstOrFail();

        $registration = TestRegistration::create([
            'name' => 'Jean Test',
            'prenoms' => 'Jean Claude',
            'departement' => 'Donga',
            'commune' => 'Djougou',
            'school' => 'École Claire',
            'email' => 'jean@example.com',
            'phone' => '0123456789',
            'level' => '3e',
            'payment_method' => 'celtiis',
            'payment_proof' => 'uploads/payments/recu.jpg',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.test-registrations.index'))
            ->assertOk()
            ->assertSee('recu.jpg')
            ->assertSee('Justificatif de Jean Claude');

        $this->get(route('admin.test-registrations.show', $registration))
            ->assertOk()
            ->assertSee('recu.jpg')
            ->assertSee('Ouvrir la capture en grand')
            ->assertSee('<img', false);
    }

    public function test_admin_can_export_test_registrations_to_pdf(): void
    {
        $admin = User::where('email', 'admin@ongtauf.org')->firstOrFail();

        TestRegistration::create([
            'name' => 'Jean Test',
            'prenoms' => 'Jean Claude',
            'departement' => 'Donga',
            'commune' => 'Djougou',
            'school' => 'École Claire',
            'email' => 'jean@example.com',
            'phone' => '0123456789',
            'level' => '3e',
        ]);

        $this->get(route('admin.test-registrations.export'))
            ->assertRedirect(route('admin.login'));

        $response = $this->actingAs($admin)->get(route('admin.test-registrations.export'));

        $response->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->assertStringStartsWith('%PDF', $response->getContent());
        $this->assertStringContainsString('inscriptions-test-tauf-', $response->headers->get('Content-Disposition'));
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
