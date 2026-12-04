<?php

namespace Tests\Feature;

use App\Models\TeamMember;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeamDisplayTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_seeded_council_members_are_visible(): void
    {
        $this->get(route('pages.about'))
            ->assertOk()
            ->assertSee('Conseil d’administration')
            ->assertSee('SAMBIENI Narcisse')
            ->assertSee('Fondateur, Président du conseil d’administration')
            ->assertSee('GNAGO Dopo François')
            ->assertSee('Secrétaire général')
            ->assertSee('GUEDEGUE Awesso Clément')
            ->assertSee('Trésorier général')
            ->assertSee('ABOUDOU Issifou')
            ->assertSee('Secrétaire général adjoint, Conseiller technique à la dictée')
            ->assertSee('SOSSOU BIADJA Childéric')
            ->assertSee('Conseiller technique à la formation')
            ->assertSee('SABI NANTA Djibril')
            ->assertSee('Conseiller technique à l’environnement')
            ->assertSee('YOA Mathieu')
            ->assertSee('Conseiller technique à l’engagement civique')
            ->assertSee('mailto:narcissesambieni@gmail.com', false)
            ->assertSee('Narcisse SAMBIENI')
            ->assertDontSee('Président TAUF')
            ->assertDontSee('Vice-président TAUF')
            ->assertDontSee('Directeur Général TAUF')
            ->assertDontSee('Conseiller pédagogique TAUF')
            ->assertDontSee('Conseillère jeunesse TAUF')
            ->assertDontSee('Prénom Nom');

        $this->assertDatabaseMissing('team_members', ['name' => 'Président TAUF'])
            ->assertDatabaseMissing('team_members', ['name' => 'Vice-président TAUF'])
            ->assertDatabaseMissing('team_members', ['name' => 'Conseiller pédagogique TAUF'])
            ->assertDatabaseMissing('team_members', ['name' => 'Conseillère jeunesse TAUF'])
            ->assertDatabaseMissing('team_members', ['name' => 'Directeur Général', 'group' => 'conseil'])
            ->assertDatabaseMissing('team_members', ['name' => 'Directeur Technique à la Formation'])
            ->assertDatabaseMissing('team_members', ['name' => 'Directeur Technique à la Dictée'])
            ->assertDatabaseMissing('team_members', ['name' => 'Directeur Technique à l’environnement']);
    }

    public function test_seeded_volunteers_are_visible(): void
    {
        $this->get(route('pages.about'))
            ->assertOk()
            ->assertSee('Nos bénévoles')
            ->assertSee('Coordinateurs départementaux')
            ->assertSee('ABOUDOU Issifou')
            ->assertSee('THE-DJENI Aziz')
            ->assertSee('MOUCOURE Hadi')
            ->assertSee('ANAGO Corneille')
            ->assertSee('Coordinateur départemental — Atacora')
            ->assertSee('Coordinateur départemental — Donga')
            ->assertSee('Coordinateur départemental — Borgou')
            ->assertSee('Coordinateur départemental — Alibori')
            ->assertSee('Photo de THE-DJENI Aziz')
            ->assertSee('Photo de MOUCOURE Hadi')
            ->assertSee('Photo de ANAGO Corneille')
            ->assertDontSee('Coordinateur départemental Donga')
            ->assertSee('Bénévole animation')
            ->assertSee('Bénévole lecture')
            ->assertSee('Bénévole événements')
            ->assertSee('Bénévole communication')
            ->assertSee('Bénévole accueil')
            ->assertSee('Bénévole suivi pédagogique')
            ->assertDontSee('Photo de Bénévole animation')
            ->assertDontSee('Prénom Nom');
    }

    public function test_about_page_displays_council_organigram_and_volunteers(): void
    {
        TeamMember::create([
            'name' => 'Dr. Kofi Mensah',
            'role' => 'Président du conseil',
            'group' => 'conseil',
            'photo' => 'images/placeholder.svg',
            'order' => 0,
            'is_active' => true,
        ]);
        TeamMember::create([
            'name' => 'Aminata Sossou',
            'role' => 'Secrétaire',
            'group' => 'conseil',
            'photo' => 'images/placeholder.svg',
            'order' => 1,
            'is_active' => true,
        ]);
        TeamMember::create([
            'name' => 'Bénévole TAUF',
            'role' => 'Animation',
            'group' => 'volontaires',
            'photo' => 'images/placeholder.svg',
            'order' => 0,
            'is_active' => true,
        ]);

        $this->get(route('pages.about'))
            ->assertOk()
            ->assertSee('Conseil d’administration')
            ->assertSee('Nos bénévoles')
            ->assertSee('Dr. Kofi Mensah')
            ->assertSee('Aminata Sossou')
            ->assertSee('Bénévole TAUF')
            ->assertDontSee('Photo de Bénévole TAUF')
            ->assertDontSee('Prénom Nom');
    }

    public function test_admin_can_filter_team_by_group(): void
    {
        $admin = User::where('email', 'admin@ongtauf.org')->firstOrFail();

        TeamMember::create([
            'name' => 'Dr. Kofi Mensah',
            'group' => 'conseil',
            'is_active' => true,
        ]);
        TeamMember::create([
            'name' => 'Bénévole TAUF',
            'group' => 'volontaires',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.team.index', ['group' => 'volontaires']))
            ->assertOk()
            ->assertSee('Bénévole TAUF')
            ->assertDontSee('Dr. Kofi Mensah');
    }

    public function test_admin_can_edit_and_update_a_team_member(): void
    {
        $admin = User::where('email', 'admin@ongtauf.org')->firstOrFail();
        $member = TeamMember::where('name', 'Prénom Nom')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.team.edit', $member))
            ->assertOk()
            ->assertSee('Modifier le membre')
            ->assertSee('value="Prénom Nom"', false)
            ->assertSee('action="'.route('admin.team.update', $member).'"', false);

        $this->put(route('admin.team.update', $member), [
            'name' => 'Nouveau membre TAUF',
            'role' => 'Directeur Général',
            'group' => 'conseil',
            'bio' => 'Biographie mise à jour.',
            'email' => 'directeur@ongtauf.org',
            'phone' => '+229 01 00 00 00',
            'order' => 4,
            'photo' => 'images/placeholder.svg',
            'is_active' => 1,
        ])
            ->assertRedirect(route('admin.team.index'));

        $this->assertDatabaseHas('team_members', [
            'id' => $member->id,
            'name' => 'Nouveau membre TAUF',
            'role' => 'Directeur Général',
            'group' => 'conseil',
            'bio' => 'Biographie mise à jour.',
            'is_active' => true,
        ]);
    }
}
