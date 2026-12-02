<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\Event;
use App\Models\Page;
use App\Models\Post;
use App\Models\Program;
use App\Models\Project;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class FrontPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    /**
     * @param  non-empty-string  $route
     */
    #[DataProvider('staticRoutes')]
    public function test_static_front_pages_render(string $route): void
    {
        $this->get(route($route))->assertOk();
    }

    public function test_bibliography_has_a_separate_main_menu_link(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="'.route('bibliography').'"', false)
            ->assertSee('Bibliographie');
    }

    public function test_detail_pages_render(): void
    {
        $routes = [
            [route('programs.show', Program::where('slug', '!=', 'dictee-pgl-benin')->firstOrFail())],
            [route('projects.show', Project::first())],
            [route('posts.show', Post::first())],
            [route('events.show', Event::first())],
            [route('media.album', Album::first())],
            [route('pages.show', Page::first())],
        ];

        foreach ($routes as [$url]) {
            $this->get($url)->assertOk();
        }
    }

    public function test_events_index_redirects_to_merged_page(): void
    {
        $this->get(route('events.index'))->assertRedirect(route('posts.index'));
    }

    public function test_media_index_redirects_to_merged_page(): void
    {
        $this->get(route('media.index'))->assertRedirect(route('projects.index'));
    }

    public function test_legacy_page_urls_redirect_to_canonical_cms_pages(): void
    {
        $redirects = [
            'about.index' => route('pages.show', ['page' => 'a-propos']),
            'about.history' => route('pages.show', ['page' => 'notre-histoire']),
            'about.mission' => route('pages.show', ['page' => 'a-propos']).'#mission',
            'about.organisation' => route('pages.show', ['page' => 'a-propos']).'#organisation',
            'support' => route('pages.show', ['page' => 'nous-soutenir']),
            'legal' => route('pages.show', ['page' => 'mentions-legales']),
            'privacy' => route('pages.show', ['page' => 'politique-de-confidentialite']),
            'faq' => route('pages.show', ['page' => 'faq']),
        ];

        foreach ($redirects as $legacyRoute => $destination) {
            $this->get(route($legacyRoute))->assertRedirect($destination);
        }

        $this->get(route('pages.show', ['page' => 'mission-vision-valeurs']))
            ->assertRedirect(route('pages.show', ['page' => 'a-propos']).'#mission');

        $this->get(route('pages.join'))->assertRedirect(route('join'));
    }

    public function test_join_page_uses_short_canonical_url(): void
    {
        $this->get(route('join'))
            ->assertOk()
            ->assertSee('Nous rejoindre');
    }

    public function test_sitemap_contains_only_canonical_cms_page_urls(): void
    {
        $this->get(route('sitemap'))
            ->assertOk()
            ->assertSee(route('pages.show', ['page' => 'a-propos']), false)
            ->assertSee(route('join'), false)
            ->assertDontSee(route('about.index'), false)
            ->assertDontSee(route('pages.join'), false)
            ->assertDontSee(route('pages.show', ['page' => 'mission-vision-valeurs']), false)
            ->assertDontSee(route('pages.show', ['page' => 'bibliographie-du-president']), false);
    }

    public function test_legal_pages_render_at_their_canonical_urls(): void
    {
        $this->get(route('pages.show', ['page' => 'mentions-legales']))
            ->assertOk()
            ->assertSee('Mentions légales');

        $this->get(route('pages.show', ['page' => 'politique-de-confidentialite']))
            ->assertOk()
            ->assertSee('Politique de confidentialité');
    }

    public function test_unknown_slug_returns_404(): void
    {
        $this->get('/programmes/slug-inexistant')->assertNotFound();
    }

    public function test_viewing_content_increments_views(): void
    {
        $cases = [
            ['programs.show', Program::where('slug', '!=', 'dictee-pgl-benin')->firstOrFail()],
            ['projects.show', Project::first()],
            ['posts.show', Post::first()],
            ['events.show', Event::first()],
            ['media.album', Album::first()],
        ];

        foreach ($cases as [$route, $model]) {
            $before = $model->views;

            $this->get(route($route, $model))->assertOk();

            $this->assertSame($before + 1, $model->fresh()->views, "Views not incremented for [{$route}]");
        }
    }

    public static function staticRoutes(): array
    {
        return array_map(fn ($r) => [$r], [
            'home',
            'pages.about',
            'programs.index',
            'projects.index',
            'posts.index',
            'contact',
            'pages.support',
            'join',
            'pages.faq',
            'sitemap',
            'robots',
        ]);
    }
}
