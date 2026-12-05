<?php

namespace Tests\Feature;

use App\Mail\RegistrationConfirmation;
use App\Models\DicteeRegistration;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DicteeRegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_dictee_registration_page_shows_fee_and_cm1_cm2_levels(): void
    {
        $this->get(route('dictee'))
            ->assertOk()
            ->assertSee('Inscription à la Dictée P.G.L.')
            ->assertSee('action="'.route('dictee.registration.store').'"', false)
            ->assertSee('1 200 F')
            ->assertSee('CM1')
            ->assertSee('CM2')
            ->assertSee('Paiement des frais d’inscription')
            ->assertSee('01 95 06 78 43')
            ->assertSee('01 67 90 39 86')
            ->assertSee('01 48 90 97 43')
            ->assertSee('Référence de transaction')
            ->assertSee('Capture ou reçu du paiement');
    }

    public function test_dictee_registration_is_saved_and_confirmed(): void
    {
        Mail::fake();

        $this->post(route('dictee.registration.store'), [
            'name' => 'Kofi Doe',
            'prenoms' => 'Kofi Ami',
            'departement' => 'Atacora',
            'commune' => 'Natitingou',
            'school' => 'École Sainte-Anne',
            'email' => 'parent@example.com',
            'phone' => '97876543',
            'level' => 'CM2',
            'payment_method' => 'mtn',
            'payment_reference' => 'DT-98765',
        ])->assertRedirect(route('dictee'));

        Mail::assertSent(RegistrationConfirmation::class, fn (RegistrationConfirmation $mail) => $mail->hasTo('parent@example.com')
            && str_contains($mail->envelope()->subject, 'Dictée P.G.L.'));

        $this->assertDatabaseHas('dictee_registrations', [
            'name' => 'Kofi Doe',
            'prenoms' => 'Kofi Ami',
            'departement' => 'Atacora',
            'commune' => 'Natitingou',
            'school' => 'École Sainte-Anne',
            'email' => 'parent@example.com',
            'phone' => '97876543',
            'level' => 'CM2',
            'status' => 'inscrit',
            'payment_method' => 'mtn',
            'payment_reference' => 'DT-98765',
            'payment_status' => 'en_attente',
            'amount' => config('registration.fee'),
        ]);

        $this->get(route('dictee'))
            ->assertOk()
            ->assertSee('Votre inscription est enregistrée')
            ->assertSee('Un e-mail de confirmation a été envoyé à parent@example.com')
            ->assertSee('Kofi Ami')
            ->assertSee('Contact du parent')
            ->assertSee('1 200 F')
            ->assertSee('Paiement des frais d’inscription')
            ->assertSee('01 95 06 78 43')
            ->assertSee('01 67 90 39 86')
            ->assertSee('01 48 90 97 43')
            ->assertSee('DT-98765');
    }

    public function test_dictee_registration_accepts_a_payment_proof_without_reference(): void
    {
        Mail::fake();
        Storage::fake('public');

        $this->post(route('dictee.registration.store'), [
            'name' => 'Kofi Doe',
            'prenoms' => 'Kofi Ami',
            'departement' => 'Atacora',
            'commune' => 'Natitingou',
            'school' => 'École Sainte-Anne',
            'email' => 'parent@example.com',
            'phone' => '97876543',
            'level' => 'CM2',
            'payment_method' => 'mtn',
            'payment_proof' => UploadedFile::fake()->image('recu.jpg'),
        ])->assertRedirect(route('dictee'));

        $registration = DicteeRegistration::firstOrFail();

        $this->assertNull($registration->payment_reference);
        $this->assertNotNull($registration->payment_proof);
        Storage::disk('public')->assertExists($registration->payment_proof);

        $this->get(route('dictee'))
            ->assertOk()
            ->assertSee('Capture ou reçu joint');
    }

    public function test_dictee_registration_rejects_other_departments_and_levels(): void
    {
        $this->post(route('dictee.registration.store'), [
            'departement' => 'Atlantique',
            'level' => '6e',
        ])->assertSessionHasErrors(['departement', 'level']);
    }

    public function test_admin_can_see_dictee_registrations(): void
    {
        $admin = User::where('email', 'admin@ongtauf.org')->firstOrFail();

        $registration = DicteeRegistration::create([
            'name' => 'Kofi Doe',
            'prenoms' => 'Kofi Ami',
            'departement' => 'Atacora',
            'commune' => 'Natitingou',
            'school' => 'École Sainte-Anne',
            'email' => 'parent@example.com',
            'phone' => '97876543',
            'level' => 'CM2',
        ]);

        $this->assertFalse(Route::has('admin.dictee-registrations.destroy'));
        $this->assertFalse(Route::has('admin.dictee-registrations.edit'));

        $this->actingAs($admin)
            ->get(route('admin.dictee-registrations.index'))
            ->assertOk()
            ->assertSee('Kofi Ami')
            ->assertSee('Inscriptions à la Dictée P.G.L.')
            ->assertSee('Exporter en PDF')
            ->assertDontSee('Supprimer cette inscription');

        $this->get(route('admin.dictee-registrations.show', $registration))
            ->assertOk()
            ->assertSee('Contact du parent')
            ->assertSee('CM2')
            ->assertSee('Paiement')
            ->assertSee('En attente')
            ->assertDontSee('Supprimer cette inscription')
            ->assertDontSee('Statut')
            ->assertDontSee('Adresse IP');
    }

    public function test_admin_can_validate_a_dictee_payment(): void
    {
        $admin = User::where('email', 'admin@ongtauf.org')->firstOrFail();

        $registration = DicteeRegistration::create([
            'name' => 'Kofi Doe',
            'prenoms' => 'Kofi Ami',
            'departement' => 'Atacora',
            'commune' => 'Natitingou',
            'school' => 'École Sainte-Anne',
            'email' => 'parent@example.com',
            'phone' => '97876543',
            'level' => 'CM2',
            'payment_method' => 'mtn',
            'payment_reference' => 'DT-98765',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.dictee-registrations.payment', $registration), ['payment_status' => 'paye'])
            ->assertRedirect(route('admin.dictee-registrations.show', $registration));

        $registration->refresh();

        $this->assertSame('paye', $registration->payment_status);
        $this->assertNotNull($registration->paid_at);
    }

    public function test_admin_can_export_dictee_registrations_to_pdf(): void
    {
        $admin = User::where('email', 'admin@ongtauf.org')->firstOrFail();

        DicteeRegistration::create([
            'name' => 'Kofi Doe',
            'prenoms' => 'Kofi Ami',
            'departement' => 'Atacora',
            'commune' => 'Natitingou',
            'school' => 'École Sainte-Anne',
            'email' => 'parent@example.com',
            'phone' => '97876543',
            'level' => 'CM2',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dictee-registrations.export'));

        $response->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->assertStringStartsWith('%PDF', $response->getContent());
        $this->assertStringContainsString('inscriptions-dictee-pgl-', $response->headers->get('Content-Disposition'));
    }
}
