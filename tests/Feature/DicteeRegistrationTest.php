<?php

namespace Tests\Feature;

use App\Models\DicteeRegistration;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
            ->assertSee('1 300 F')
            ->assertSee('CM1')
            ->assertSee('CM2');
    }

    public function test_dictee_registration_is_saved_and_confirmed(): void
    {
        $this->post(route('dictee.registration.store'), [
            'name' => 'Kofi Doe',
            'prenoms' => 'Kofi Ami',
            'departement' => 'Atacora',
            'commune' => 'Natitingou',
            'school' => 'École Sainte-Anne',
            'email' => 'parent@example.com',
            'phone' => '97876543',
            'level' => 'CM2',
        ])->assertRedirect(route('dictee'));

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
        ]);

        $this->get(route('dictee.registration.show'))
            ->assertOk()
            ->assertSee('Votre inscription est enregistrée')
            ->assertSee('Kofi Ami')
            ->assertSee('Contact du parent')
            ->assertSee('1 300 F');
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

        $this->actingAs($admin)
            ->get(route('admin.dictee-registrations.index'))
            ->assertOk()
            ->assertSee('Kofi Ami')
            ->assertSee('Inscriptions à la Dictée P.G.L.');

        $this->get(route('admin.dictee-registrations.show', $registration))
            ->assertOk()
            ->assertSee('Contact du parent')
            ->assertSee('CM2');
    }
}
