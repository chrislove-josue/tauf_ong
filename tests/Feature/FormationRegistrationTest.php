<?php

namespace Tests\Feature;

use App\Mail\RegistrationConfirmation;
use App\Models\Formation;
use App\Models\FormationRegistration;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FormationRegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_formation_registration_page_shows_required_fields(): void
    {
        $formation = Formation::published()->firstOrFail();

        $this->get(route('formations.show', $formation))
            ->assertOk()
            ->assertSee('Inscription à une formation')
            ->assertSee('action="'.route('formations.registration.store', $formation).'"', false)
            ->assertSee('Prénoms')
            ->assertSee('Contact')
            ->assertSee('Paiement des frais d’inscription')
            ->assertSee('01 95 06 78 43')
            ->assertSee('01 67 90 39 86')
            ->assertSee('01 48 90 97 43')
            ->assertSee('Référence de transaction')
            ->assertSee('Capture ou reçu du paiement');
    }

    public function test_formation_registration_is_saved_and_confirmed(): void
    {
        Mail::fake();

        $formation = Formation::published()->firstOrFail();

        $this->post(route('formations.registration.store', $formation), [
            'name' => 'Aminata Doe',
            'prenoms' => 'Aminata Alice',
            'email' => 'aminata@example.com',
            'phone' => '97112233',
            'payment_method' => 'moov',
            'payment_reference' => 'MP-12345',
        ])->assertRedirect(route('formations.show', $formation));

        Mail::assertSent(RegistrationConfirmation::class, fn (RegistrationConfirmation $mail) => $mail->hasTo('aminata@example.com')
            && str_contains($mail->envelope()->subject, 'Formation : '.$formation->title));

        $this->assertDatabaseHas('formation_registrations', [
            'formation_id' => $formation->id,
            'name' => 'Aminata Doe',
            'prenoms' => 'Aminata Alice',
            'email' => 'aminata@example.com',
            'phone' => '97112233',
            'status' => 'inscrit',
            'payment_method' => 'moov',
            'payment_reference' => 'MP-12345',
            'payment_status' => 'en_attente',
            'amount' => config('registration.fee'),
        ]);

        $this->get(route('formations.show', $formation))
            ->assertOk()
            ->assertSee('Votre inscription est enregistrée')
            ->assertSee('Un e-mail de confirmation a été envoyé à aminata@example.com')
            ->assertSee('Aminata Alice')
            ->assertSee($formation->title)
            ->assertSee(config('registration.fee_label'))
            ->assertSee('Paiement des frais d’inscription')
            ->assertSee('01 95 06 78 43')
            ->assertSee('01 67 90 39 86')
            ->assertSee('01 48 90 97 43')
            ->assertSee('MP-12345');
    }

    public function test_formation_registration_accepts_a_payment_proof_without_reference(): void
    {
        Mail::fake();
        Storage::fake('public');

        $formation = Formation::published()->firstOrFail();

        $this->post(route('formations.registration.store', $formation), [
            'name' => 'Aminata Doe',
            'prenoms' => 'Aminata Alice',
            'email' => 'aminata@example.com',
            'phone' => '97112233',
            'payment_method' => 'moov',
            'payment_proof' => UploadedFile::fake()->image('recu.jpg'),
        ])->assertRedirect(route('formations.show', $formation));

        $registration = FormationRegistration::firstOrFail();

        $this->assertNull($registration->payment_reference);
        $this->assertNotNull($registration->payment_proof);
        Storage::disk('public')->assertExists($registration->payment_proof);

        $this->get(route('formations.show', $formation))
            ->assertOk()
            ->assertSee('Capture ou reçu joint');
    }

    public function test_formation_registration_requires_name_prenoms_email_and_phone(): void
    {
        $formation = Formation::published()->firstOrFail();

        $this->post(route('formations.registration.store', $formation), [])
            ->assertSessionHasErrors(['name', 'prenoms', 'email', 'phone', 'payment_method', 'payment_reference', 'payment_proof']);
    }

    public function test_admin_can_see_formation_registrations(): void
    {
        $admin = User::where('email', 'admin@ongtauf.org')->firstOrFail();
        $formation = Formation::published()->firstOrFail();

        $registration = FormationRegistration::create([
            'formation_id' => $formation->id,
            'name' => 'Aminata Doe',
            'prenoms' => 'Aminata Alice',
            'email' => 'aminata@example.com',
            'phone' => '97112233',
        ]);

        $this->assertTrue(Route::has('admin.formation-registrations.destroy'));
        $this->assertFalse(Route::has('admin.formation-registrations.edit'));

        $this->actingAs($admin)
            ->get(route('admin.formation-registrations.index'))
            ->assertOk()
            ->assertSee('Aminata Alice')
            ->assertSee('Inscriptions aux formations')
            ->assertSee('Exporter en PDF')
            ->assertDontSee('Supprimer cette inscription');

        $this->get(route('admin.formation-registrations.show', $registration))
            ->assertOk()
            ->assertSee('Contact')
            ->assertSee($formation->title)
            ->assertSee('Paiement')
            ->assertSee('En attente')
            ->assertDontSee('Supprimer cette inscription')
            ->assertDontSee('Statut')
            ->assertDontSee('Adresse IP');
    }

    public function test_admin_can_validate_a_formation_payment(): void
    {
        $admin = User::where('email', 'admin@ongtauf.org')->firstOrFail();
        $formation = Formation::published()->firstOrFail();

        $registration = FormationRegistration::create([
            'formation_id' => $formation->id,
            'name' => 'Aminata Doe',
            'prenoms' => 'Aminata Alice',
            'email' => 'aminata@example.com',
            'phone' => '97112233',
            'payment_method' => 'moov',
            'payment_reference' => 'MP-12345',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.formation-registrations.payment', $registration), ['payment_status' => 'paye'])
            ->assertRedirect(route('admin.formation-registrations.show', $registration));

        $registration->refresh();

        $this->assertSame('paye', $registration->payment_status);
        $this->assertNotNull($registration->paid_at);
    }

    public function test_admin_can_export_formation_registrations_to_pdf(): void
    {
        $admin = User::where('email', 'admin@ongtauf.org')->firstOrFail();
        $formation = Formation::published()->firstOrFail();

        FormationRegistration::create([
            'formation_id' => $formation->id,
            'name' => 'Aminata Doe',
            'prenoms' => 'Aminata Alice',
            'email' => 'aminata@example.com',
            'phone' => '97112233',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.formation-registrations.export'));

        $response->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->assertStringStartsWith('%PDF', $response->getContent());
        $this->assertStringContainsString('inscriptions-formations-', $response->headers->get('Content-Disposition'));
    }
}
