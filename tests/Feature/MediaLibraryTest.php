<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\Post;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaLibraryTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);

        $this->admin = User::where('email', 'admin@ongtauf.org')->firstOrFail();
    }

    public function test_media_library_lists_only_images_for_the_picker(): void
    {
        Media::create([
            'title' => 'Photo atelier',
            'file_path' => 'media/photo-atelier.jpg',
            'type' => 'image',
        ]);

        Media::create([
            'title' => 'Document PDF',
            'file_path' => 'media/document.pdf',
            'type' => 'document',
        ]);

        $response = $this->actingAs($this->admin)
            ->getJson(route('admin.media.library'))
            ->assertOk();

        $paths = collect($response->json('images'))->pluck('path');

        $this->assertTrue($paths->contains('media/photo-atelier.jpg'));
        $this->assertFalse($paths->contains('media/document.pdf'));
    }

    public function test_media_library_can_be_filtered(): void
    {
        Media::create([
            'title' => 'Atelier de lecture',
            'file_path' => 'media/atelier.jpg',
            'type' => 'image',
        ]);

        Media::create([
            'title' => 'Remise de prix',
            'file_path' => 'media/remise.jpg',
            'type' => 'image',
        ]);

        $response = $this->actingAs($this->admin)
            ->getJson(route('admin.media.library', ['q' => 'lecture']))
            ->assertOk();

        $titles = collect($response->json('images'))->pluck('title');

        $this->assertTrue($titles->contains('Atelier de lecture'));
        $this->assertFalse($titles->contains('Remise de prix'));
    }

    public function test_guest_cannot_access_media_library(): void
    {
        $this->getJson(route('admin.media.library'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_form_exposes_the_media_picker(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.posts.create'))
            ->assertOk()
            ->assertSee('data-media-picker', false)
            ->assertSee('Choisir dans la médiathèque')
            ->assertSee(route('admin.media.library'), false);
    }

    public function test_uploaded_cover_file_is_stored_and_used(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin)
            ->post(route('admin.posts.store'), [
                'title' => 'Article avec image téléversée',
                'status' => 'brouillon',
                'cover' => UploadedFile::fake()->image('couverture.jpg', 1200, 750),
            ])
            ->assertRedirect(route('admin.posts.index'));

        $post = Post::where('title', 'Article avec image téléversée')->firstOrFail();

        $this->assertNotNull($post->cover);
        $this->assertStringStartsWith('posts/', $post->cover);
        Storage::disk('public')->assertExists($post->cover);
    }

    public function test_admin_can_select_an_existing_media_for_a_post_cover(): void
    {
        $media = Media::create([
            'title' => 'Couverture existante',
            'file_path' => 'media/couverture.jpg',
            'type' => 'image',
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.posts.store'), [
                'title' => 'Article avec image de la médiathèque',
                'status' => 'brouillon',
                'cover' => $media->file_path,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseHas('posts', [
            'title' => 'Article avec image de la médiathèque',
            'cover' => $media->file_path,
        ]);
    }
}
