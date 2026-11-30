<?php

namespace Tests\Feature;

use App\Filament\Resources\KamgiriImages\Pages\CreateKamgiriImage;
use App\Filament\Resources\KamgiriImages\Pages\ListKamgiriImages;
use App\Filament\Resources\ParichayImages\Pages\CreateParichayImage;
use App\Filament\Resources\ParichayImages\Pages\ListParichayImages;
use App\Models\PageImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class PageImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_navbar_gallery_dropdown_contains_kamgiri_and_parichay(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee(route('gallery.index'));
        $response->assertSee(route('kamgiri'));
        $response->assertSee(route('parichay'));
        $response->assertSee('કામગીરી');
        $response->assertSee('પરિચય');
    }

    public function test_kamgiri_page_shows_title_and_active_images_in_sequence_at_full_width(): void
    {
        PageImage::create([
            'page' => PageImage::PAGE_KAMGIRI,
            'image_path' => 'pages/kamgiri/second.webp',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        PageImage::create([
            'page' => PageImage::PAGE_KAMGIRI,
            'image_path' => 'pages/kamgiri/first.webp',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        PageImage::create([
            'page' => PageImage::PAGE_KAMGIRI,
            'image_path' => 'pages/kamgiri/inactive.webp',
            'sort_order' => 3,
            'is_active' => false,
        ]);

        PageImage::create([
            'page' => PageImage::PAGE_PARICHAY,
            'image_path' => 'pages/parichay/other.webp',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $response = $this->get('/kamgiri');

        $response->assertStatus(200);
        $response->assertSee('કામગીરી');
        $response->assertSeeInOrder([
            'pages/kamgiri/first.webp',
            'pages/kamgiri/second.webp',
        ]);
        $response->assertSee('w-full h-auto block', false);
        $response->assertDontSee('pages/kamgiri/inactive.webp');
        $response->assertDontSee('pages/parichay/other.webp');
    }

    public function test_parichay_page_shows_title_and_active_images_in_sequence_at_full_width(): void
    {
        PageImage::create([
            'page' => PageImage::PAGE_PARICHAY,
            'image_path' => 'pages/parichay/second.webp',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        PageImage::create([
            'page' => PageImage::PAGE_PARICHAY,
            'image_path' => 'pages/parichay/first.webp',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        PageImage::create([
            'page' => PageImage::PAGE_KAMGIRI,
            'image_path' => 'pages/kamgiri/other.webp',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $response = $this->get('/parichay');

        $response->assertStatus(200);
        $response->assertSee('પરિચય');
        $response->assertSeeInOrder([
            'pages/parichay/first.webp',
            'pages/parichay/second.webp',
        ]);
        $response->assertSee('w-full h-auto block', false);
        $response->assertDontSee('pages/kamgiri/other.webp');
    }

    public function test_admin_manages_kamgiri_and_parichay_separately_with_sequence(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $this->actingAs($user);

        $this->get('/admin/kamgiri-images')->assertStatus(200);
        $this->get('/admin/kamgiri-images/create')->assertStatus(200);
        $this->get('/admin/parichay-images')->assertStatus(200);
        $this->get('/admin/parichay-images/create')->assertStatus(200);

        Livewire::test(CreateKamgiriImage::class)
            ->fillForm([
                'image_path' => UploadedFile::fake()->image('kamgiri-1.png'),
                'sort_order' => 1,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        Livewire::test(CreateParichayImage::class)
            ->fillForm([
                'image_path' => UploadedFile::fake()->image('parichay-1.png'),
                'sort_order' => 1,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $kamgiri = PageImage::ofPage(PageImage::PAGE_KAMGIRI)->first();
        $parichay = PageImage::ofPage(PageImage::PAGE_PARICHAY)->first();

        $this->assertNotNull($kamgiri);
        $this->assertNotNull($parichay);

        Livewire::test(ListKamgiriImages::class)
            ->call('loadTable')
            ->assertCanSeeTableRecords([$kamgiri])
            ->assertCanNotSeeTableRecords([$parichay]);

        Livewire::test(ListParichayImages::class)
            ->call('loadTable')
            ->assertCanSeeTableRecords([$parichay])
            ->assertCanNotSeeTableRecords([$kamgiri]);

        $this->get('/admin/kamgiri-images/' . $kamgiri->id . '/edit')->assertStatus(200);
        $this->get('/admin/kamgiri-images/' . $parichay->id . '/edit')->assertStatus(404);
        $this->get('/admin/parichay-images/' . $parichay->id . '/edit')->assertStatus(200);
        $this->get('/admin/parichay-images/' . $kamgiri->id . '/edit')->assertStatus(404);
    }
}
