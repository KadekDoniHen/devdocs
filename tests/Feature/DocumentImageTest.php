<?php

namespace Tests\Feature;

use App\Models\Attachment;
use App\Models\Document;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class DocumentImageTest extends TestCase
{
    use RefreshDatabase;

    private function makePngFile(string $name = 'diagram.png'): UploadedFile
    {
        $pngBytes = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==',
            true
        );

        return UploadedFile::fake()->createWithContent($name, (string) $pngBytes);
    }

    /**
     * @return array{owner: User, project: Project, document: Document}
     */
    private function createProjectWithDocument(string $status = 'draft', bool $isPublic = false): array
    {
        $owner = User::factory()->create(['role' => 'member']);

        $project = Project::create([
            'owner_id' => $owner->id,
            'name' => 'Payment Center',
            'slug' => 'payment-center',
            'status' => 'active',
            'is_public' => $isPublic,
            'share_token' => $isPublic ? Project::generateShareToken() : null,
        ]);

        $document = Document::create([
            'project_id' => $project->id,
            'author_id' => $owner->id,
            'last_editor_id' => $owner->id,
            'title' => 'Step Proses Refund',
            'slug' => 'step-proses-refund',
            'content_markdown' => '# Step Proses Refund',
            'status' => $status,
            'version' => 1,
            'published_at' => $status === 'published' ? now() : null,
        ]);

        return [
            'owner' => $owner,
            'project' => $project,
            'document' => $document,
        ];
    }

    public function test_editor_can_upload_view_and_delete_document_image(): void
    {
        $ctx = $this->createProjectWithDocument();
        $editor = User::factory()->create(['role' => 'member']);
        $ctx['project']->members()->attach($editor->id, ['permission' => 'editor']);

        $uploadResponse = $this->actingAs($editor)->postJson(
            route('documents.attachments.store', [
                'project' => $ctx['project']->slug,
                'document' => $ctx['document']->slug,
            ]),
            ['image' => $this->makePngFile('alur [refund](v1).png')]
        );

        $uploadResponse->assertCreated()
            ->assertJsonStructure(['success', 'id', 'token', 'url', 'original_name', 'size_bytes', 'markdown', 'delete_url'])
            ->assertJson(['success' => true]);

        $token = $uploadResponse->json('token');
        $url = $uploadResponse->json('url');
        $attachmentId = $uploadResponse->json('id');
        $markdown = $uploadResponse->json('markdown');

        $this->assertStringStartsWith('![', $markdown);
        $this->assertStringEndsWith("]({$url})", $markdown);
        $this->assertDatabaseHas('attachments', [
            'id' => $attachmentId,
            'token' => $token,
            'document_id' => $ctx['document']->id,
            'storage_path' => 'db',
        ]);

        $viewResponse = $this->actingAs($editor)->get($url);
        $viewResponse->assertOk()
            ->assertHeader('Content-Type', 'image/png')
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        $this->actingAs($editor)
            ->deleteJson(route('documents.attachments.destroy', [
                'project' => $ctx['project']->slug,
                'document' => $ctx['document']->slug,
                'attachment' => $attachmentId,
            ]))
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('attachments', ['id' => $attachmentId]);
    }

    public function test_upload_rejects_svg_and_non_image_files(): void
    {
        $ctx = $this->createProjectWithDocument();

        $svgFile = UploadedFile::fake()->createWithContent(
            'xss.svg',
            '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'
        );

        $this->actingAs($ctx['owner'])
            ->postJson(
                route('documents.attachments.store', [
                    'project' => $ctx['project']->slug,
                    'document' => $ctx['document']->slug,
                ]),
                ['image' => $svgFile]
            )
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['image']);

        $textFile = UploadedFile::fake()->createWithContent('note.txt', 'not an image');

        $this->actingAs($ctx['owner'])
            ->postJson(
                route('documents.attachments.store', [
                    'project' => $ctx['project']->slug,
                    'document' => $ctx['document']->slug,
                ]),
                ['image' => $textFile]
            )
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['image']);

        $this->assertSame(0, Attachment::count());
    }

    public function test_viewer_and_outsider_cannot_upload_or_delete_images(): void
    {
        $ctx = $this->createProjectWithDocument();
        $viewer = User::factory()->create(['role' => 'member']);
        $outsider = User::factory()->create(['role' => 'member']);
        $ctx['project']->members()->attach($viewer->id, ['permission' => 'viewer']);

        $attachment = Attachment::create([
            'token' => Attachment::generateToken(),
            'document_id' => $ctx['document']->id,
            'uploader_id' => $ctx['owner']->id,
            'original_name' => 'keep.png',
            'storage_path' => 'db',
            'mime_type' => 'image/png',
            'size_bytes' => 68,
            'content_base64' => 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==',
        ]);

        foreach ([$viewer, $outsider] as $user) {
            $this->actingAs($user)
                ->postJson(
                    route('documents.attachments.store', [
                        'project' => $ctx['project']->slug,
                        'document' => $ctx['document']->slug,
                    ]),
                    ['image' => $this->makePngFile()]
                )
                ->assertForbidden();

            $this->actingAs($user)
                ->deleteJson(route('documents.attachments.destroy', [
                    'project' => $ctx['project']->slug,
                    'document' => $ctx['document']->slug,
                    'attachment' => $attachment->id,
                ]))
                ->assertForbidden();
        }

        $this->assertDatabaseHas('attachments', ['id' => $attachment->id]);
    }

    public function test_private_document_image_is_blocked_for_guests_and_non_members(): void
    {
        $ctx = $this->createProjectWithDocument(status: 'draft', isPublic: false);
        $outsider = User::factory()->create(['role' => 'member']);

        $attachment = Attachment::create([
            'token' => Attachment::generateToken(),
            'document_id' => $ctx['document']->id,
            'uploader_id' => $ctx['owner']->id,
            'original_name' => 'private.png',
            'storage_path' => 'db',
            'mime_type' => 'image/png',
            'size_bytes' => 68,
            'content_base64' => 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==',
        ]);

        $this->get($attachment->url())->assertNotFound();
        $this->actingAs($outsider)->get($attachment->url())->assertForbidden();
        $this->actingAs($ctx['owner'])->get($attachment->url())->assertOk();
    }

    public function test_public_shared_published_document_image_is_accessible_to_guests(): void
    {
        $ctx = $this->createProjectWithDocument(status: 'published', isPublic: true);

        $attachment = Attachment::create([
            'token' => Attachment::generateToken(),
            'document_id' => $ctx['document']->id,
            'uploader_id' => $ctx['owner']->id,
            'original_name' => 'public.png',
            'storage_path' => 'db',
            'mime_type' => 'image/png',
            'size_bytes' => 68,
            'content_base64' => 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==',
        ]);

        $this->get($attachment->url())
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png')
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        $ctx['document']->update(['status' => 'draft']);
        $this->get($attachment->url())->assertNotFound();
    }

    public function test_export_page_renders_document_with_inline_attachment_map(): void
    {
        $ctx = $this->createProjectWithDocument(status: 'published', isPublic: false);

        $attachment = Attachment::create([
            'token' => Attachment::generateToken(),
            'document_id' => $ctx['document']->id,
            'uploader_id' => $ctx['owner']->id,
            'original_name' => 'export-img.png',
            'storage_path' => 'db',
            'mime_type' => 'image/png',
            'size_bytes' => 68,
            'content_base64' => 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==',
        ]);

        $ctx['document']->update([
            'content_markdown' => "# Refund\n\n![export-img]({$attachment->url()})",
        ]);

        $this->actingAs($ctx['owner'])
            ->get(route('documents.export', [
                'project' => $ctx['project']->slug,
                'document' => $ctx['document']->slug,
            ]))
            ->assertOk()
            ->assertSee('Unduh HTML')
            ->assertSee($attachment->url(), false)
            ->assertSee('data:image/png;base64,', false);
    }
}
