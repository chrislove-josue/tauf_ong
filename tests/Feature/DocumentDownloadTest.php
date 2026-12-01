<?php

namespace Tests\Feature;

use App\Models\Media;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentDownloadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_realisations_page_offers_document_download(): void
    {
        $document = Media::create([
            'title' => 'Prévisions financières',
            'file_path' => 'media/previsions.pdf',
            'type' => 'document',
            'mime' => 'application/pdf',
        ]);

        $this->get(route('projects.index'))
            ->assertOk()
            ->assertSee(route('media.download', $document), false)
            ->assertSee('Télécharger');
    }

    public function test_uploaded_document_can_be_downloaded(): void
    {
        Storage::fake('public');

        $media = Media::create([
            'title' => 'Guide PDF',
            'file_path' => 'documents/guide.pdf',
            'type' => 'document',
            'mime' => 'application/pdf',
            'size' => 14,
        ]);

        Storage::disk('public')->put('documents/guide.pdf', '%PDF-1.4 test');

        $response = $this->get(route('media.download', $media));

        $response->assertOk();
        $this->assertStringContainsString('guide-pdf.pdf', $response->headers->get('Content-Disposition'));
        $this->assertSame('%PDF-1.4 test', $response->streamedContent());
    }

    public function test_external_document_url_redirects(): void
    {
        $media = Media::create([
            'title' => 'Document externe',
            'file_path' => '',
            'url' => 'https://example.org/document.pdf',
            'type' => 'document',
        ]);

        $this->get(route('media.download', $media))
            ->assertRedirect('https://example.org/document.pdf');
    }

    public function test_non_document_media_cannot_be_downloaded(): void
    {
        $media = Media::create([
            'title' => 'Image',
            'file_path' => 'images/placeholder.svg',
            'type' => 'image',
        ]);

        $this->get(route('media.download', $media))->assertNotFound();
    }
}
