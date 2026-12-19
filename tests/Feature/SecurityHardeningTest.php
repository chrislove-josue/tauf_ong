<?php

namespace Tests\Feature;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Models\DicteeRegistration;
use App\Models\Formation;
use App\Models\FormationRegistration;
use App\Models\TestRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
        Storage::fake('public');
    }

    public function test_dictee_registration_cannot_be_duplicated_for_current_edition(): void
    {
        $payload = [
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
        ];

        $this->post(route('dictee.registration.store'), $payload)->assertRedirect(route('dictee'));

        $this->post(route('dictee.registration.store'), $payload)
            ->assertRedirect()
            ->assertSessionHas('duplicate_message', 'Cet élève est déjà inscrit à la Dictée P.G.L. pour cette édition : Kofi Ami Kofi Doe.');

        $this->assertSame(1, DicteeRegistration::count());
    }

    public function test_test_registration_cannot_be_duplicated_for_current_edition(): void
    {
        $payload = [
            'name' => 'Doe',
            'prenoms' => 'Jean',
            'departement' => 'Donga',
            'commune' => 'Djougou',
            'school' => 'École Claire',
            'email' => 'jean@example.com',
            'phone' => '0123456789',
            'level' => '3e',
            'payment_method' => 'mtn',
            'payment_reference' => 'TT-12345',
        ];

        $this->post(route('test.store'), $payload)->assertRedirect(route('test.show'));

        $this->post(route('test.store'), $payload)
            ->assertRedirect()
            ->assertSessionHas('duplicate_message', 'Cet élève est déjà inscrit au Test TAUF pour cette édition : Jean Doe.');

        $this->assertSame(1, TestRegistration::where('registration_type', 'participant')->count());
    }

    public function test_alumni_registration_cannot_be_duplicated_for_same_edition(): void
    {
        $payload = [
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
        ];

        $this->post(route('test.alumni.store'), $payload)->assertRedirect(route('test.alumni'));

        $this->post(route('test.alumni.store'), $payload)
            ->assertRedirect()
            ->assertSessionHas('duplicate_message', 'Cet ancien lauréat est déjà inscrit pour cette édition du Test TAUF : Aline Sossou.');

        $this->assertSame(1, TestRegistration::where('registration_type', 'laureat')->count());
    }

    public function test_formation_registration_cannot_be_duplicated(): void
    {
        $formation = Formation::create([
            'title' => 'Formation sécurité',
            'slug' => 'formation-securite',
        ]);

        $payload = [
            'name' => 'Aminata',
            'prenoms' => 'Alice',
            'email' => 'alice@example.com',
            'phone' => '97112233',
            'payment_method' => 'mtn',
            'payment_reference' => 'FM-12345',
        ];

        $this->post(route('formations.registration.store', $formation), $payload)
            ->assertRedirect(route('formations.show', $formation));

        $this->post(route('formations.registration.store', $formation), $payload)
            ->assertRedirect()
            ->assertSessionHas('duplicate_message', 'Vous êtes déjà inscrit(e) à cette formation : Alice Aminata.');

        $this->assertSame(1, FormationRegistration::count());
    }

    public function test_uploaded_file_extension_comes_from_content_not_client_name(): void
    {
        $uploader = new class
        {
            use HandlesUploads {
                storeFile as public;
            }
        };

        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');
        $temporary = tempnam(sys_get_temp_dir(), 'tauf-upload-');
        file_put_contents($temporary, $png);

        try {
            $file = new UploadedFile($temporary, 'evil.php', 'image/png', null, true);
            $path = $uploader->storeFile($file, 'security-test');

            $this->assertSame('png', pathinfo($path, PATHINFO_EXTENSION));

            Storage::disk('public')->delete($path);
        } finally {
            @unlink($temporary);
        }
    }

    public function test_script_extension_is_never_used_for_uploaded_files(): void
    {
        $uploader = new class
        {
            use HandlesUploads {
                storeFile as public;
            }
        };

        $path = $uploader->storeFile(
            UploadedFile::fake()->createWithContent('shell.php', '<?php echo "x";'),
            'security-test'
        );

        $this->assertNotContains(pathinfo($path, PATHINFO_EXTENSION), [
            'php', 'php3', 'php4', 'php5', 'php7', 'php8', 'phtml', 'phar',
        ]);

        Storage::disk('public')->delete($path);
    }

    public function test_admin_deletion_route_requires_authentication(): void
    {
        $registration = TestRegistration::create([
            'name' => 'Doe',
            'prenoms' => 'Jean',
            'departement' => 'Donga',
            'commune' => 'Djougou',
            'email' => 'jean@example.com',
            'phone' => '0123456789',
            'level' => '3e',
        ]);

        $this->delete(route('admin.test-registrations.destroy', $registration))
            ->assertRedirect(route('admin.login'));

        $this->assertDatabaseHas('test_registrations', ['id' => $registration->id]);
    }

    public function test_admin_login_is_throttled_after_five_failures(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-19 10:00:00'));

        try {
            User::factory()->create([
                'email' => 'bruteforce@example.com',
                'password' => Hash::make('bon-mot-de-passe'),
                'role' => 'admin',
                'is_active' => true,
            ]);

            $payload = [
                'email' => 'bruteforce@example.com',
                'password' => 'mauvais-mot-de-passe',
            ];

            for ($attempt = 0; $attempt < 5; $attempt++) {
                $this->post(route('admin.login.post'), $payload)
                    ->assertSessionHasErrors(['email' => 'Identifiants incorrects.']);
            }

            $this->post(route('admin.login.post'), $payload)
                ->assertSessionHasErrors(['email' => 'Trop de tentatives. Réessayez dans 60 secondes.']);

            $this->assertGuest();
        } finally {
            Carbon::setTestNow();
        }
    }
}
