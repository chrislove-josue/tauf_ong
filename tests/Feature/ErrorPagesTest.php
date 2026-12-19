<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use RuntimeException;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        foreach ([403, 419, 429, 500, 503, 418, 502] as $status) {
            Route::get('/_erreur/'.$status, fn () => abort($status));
        }
    }

    public function test_404_page_is_branded_and_in_french(): void
    {
        $this->get('/page-qui-nexiste-pas')
            ->assertNotFound()
            ->assertSee('404')
            ->assertSee('Page introuvable')
            ->assertSee('ONG TAUF')
            ->assertSee('Retour à l’accueil');
    }

    public function test_403_page_is_branded_and_in_french(): void
    {
        $this->get('/_erreur/403')
            ->assertStatus(403)
            ->assertSee('403')
            ->assertSee('Accès refusé')
            ->assertSee('Se connecter');
    }

    public function test_419_page_is_branded_and_in_french(): void
    {
        $this->get('/_erreur/419')
            ->assertStatus(419)
            ->assertSee('419')
            ->assertSee('Session expirée')
            ->assertSee('Recharger la page');
    }

    public function test_429_page_is_branded_and_in_french(): void
    {
        $this->get('/_erreur/429')
            ->assertStatus(429)
            ->assertSee('429')
            ->assertSee('Trop de demandes')
            ->assertSee('Patientez quelques instants');
    }

    public function test_500_page_is_branded_and_in_french(): void
    {
        $this->get('/_erreur/500')
            ->assertStatus(500)
            ->assertSee('500')
            ->assertSee('Erreur interne du serveur')
            ->assertSee('Notre équipe technique a été informée');
    }

    public function test_503_page_is_branded_and_in_french(): void
    {
        $this->get('/_erreur/503')
            ->assertStatus(503)
            ->assertSee('503')
            ->assertSee('Site temporairement indisponible')
            ->assertSee('opération de maintenance');
    }

    public function test_unknown_4xx_uses_generic_page_with_its_status_code(): void
    {
        $this->get('/_erreur/418')
            ->assertStatus(418)
            ->assertSee('418')
            ->assertSee('Requête impossible');
    }

    public function test_unknown_5xx_uses_generic_page_with_its_status_code(): void
    {
        $this->get('/_erreur/502')
            ->assertStatus(502)
            ->assertSee('502')
            ->assertSee('Service momentanément indisponible');
    }

    public function test_real_exception_uses_branded_500_without_leaking_details(): void
    {
        config(['app.debug' => false]);

        Route::get('/_erreur/exception', fn () => throw new RuntimeException('secret interne ne pas afficher'));

        $this->get('/_erreur/exception')
            ->assertStatus(500)
            ->assertSee('Erreur interne du serveur')
            ->assertDontSee('secret interne ne pas afficher');
    }
}
