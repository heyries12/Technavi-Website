<?php

namespace Tests\Feature;

use App\Models\LibraryPart;
use App\Models\Tutorial;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MediaAssetsTest extends TestCase
{
    use RefreshDatabase;

    public function test_required_component_artwork_is_present_and_nonempty(): void
    {
        $files = [
            'cpu.png',
            'motherboard.png',
            'ram.png',
            'psu.png',
            'storage-drive.png',
            'monitor.png',
            'keyboard.png',
            'mouse.png',
            'speaker.png',
            'usb-flash-drive.png',
            'component-fallback.png',
        ];

        foreach ($files as $file) {
            $path = public_path('images/components/'.$file);
            $this->assertFileExists($path);
            $this->assertGreaterThan(0, filesize($path), $file.' must not be empty.');
        }
    }

    public function test_missing_component_media_uses_the_local_fallback(): void
    {
        $part = new LibraryPart([
            'name' => 'Unknown Hardware',
            'image_path' => '/images/components/not-present.png',
        ]);

        $this->assertStringEndsWith('/images/components/component-fallback.png', $part->image_url);
    }

    public function test_peripheral_titles_use_the_matching_artwork(): void
    {
        config()->set('services.admin.email', 'media-admin@example.test');
        config()->set('services.admin.password', 'MediaAdmin1!');
        $this->seed(DatabaseSeeder::class);

        $expected = [
            'Monitor (Display)' => '/images/components/monitor.png',
            'Keyboard' => '/images/components/keyboard.png',
            'Mouse (Pointing Device)' => '/images/components/mouse.png',
            'Speaker (Audio Output)' => '/images/components/speaker.png',
            'USB Flash Drive' => '/images/components/usb-flash-drive.png',
        ];

        foreach ($expected as $name => $imagePath) {
            $this->assertDatabaseHas('library_parts', [
                'name' => $name,
                'image_path' => $imagePath,
            ]);
        }
    }

    public function test_public_tutorial_thumbnail_paths_are_resolved_directly(): void
    {
        $tutorial = new Tutorial([
            'thumbnail_path' => '/images/thumbnails/routers-switches-thumbnail.png',
        ]);

        $this->assertStringEndsWith('/images/thumbnails/routers-switches-thumbnail.png', $tutorial->thumbnail_url);
    }

    public function test_seeded_media_pages_render_successfully(): void
    {
        config()->set('services.admin.email', 'media-admin@example.test');
        config()->set('services.admin.password', 'MediaAdmin1!');
        $this->seed(DatabaseSeeder::class);

        foreach (['core', 'peripheral', 'graphics', 'network', 'external'] as $category) {
            $this->get('/parts/'.$category)
                ->assertOk()
                ->assertSee('componentExplorer', escape: false);
        }

        $this->get('/tutorial')
            ->assertOk()
            ->assertSee('useNextImageFallback', escape: false)
            ->assertSee('CORE COMPONENTS');

        $tutorial = Tutorial::query()->published()->firstOrFail();

        $this->get(route('tutorial.show', $tutorial->slug))
            ->assertOk()
            ->assertSee($tutorial->title)
            ->assertSee('Module notes');
    }
}
