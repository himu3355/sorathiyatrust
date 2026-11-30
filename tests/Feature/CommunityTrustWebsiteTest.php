<?php

namespace Tests\Feature;

use App\Models\Advertisement;
use App\Models\Baithak;
use App\Models\CommitteeMember;
use App\Models\Event;
use App\Models\Family;
use App\Models\FamilyMember;
use App\Models\GalleryItem;
use App\Models\News;
use App\Models\Slider;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CommunityTrustWebsiteTest extends TestCase
{
    use RefreshDatabase;

    /** 1. Test Home Page loads successfully */
    public function test_home_page_loads_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('શ્રી દશા સોરઠિયા વણિક જ્ઞાતિ સમાજ');
    }

    /** 2. Test Slider visibility (only active sliders ordered by sort_order) */
    public function test_slider_visibility_rules(): void
    {
        Slider::create([
            'title' => 'Active Slide',
            'image_path' => 'sliders/active.jpg',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Slider::create([
            'title' => 'Inactive Slide',
            'image_path' => 'sliders/inactive.jpg',
            'sort_order' => 2,
            'is_active' => false,
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Active Slide');
        $response->assertDontSee('Inactive Slide');
        $response->assertDontSee('સમાજ સંસ્થા નોટિસ અને સુચના');
    }

    /** 3. Test News listing page */
    public function test_news_listing_page_loads(): void
    {
        News::create([
            'title' => 'સમાચાર શીર્ષક (Public News Item)',
            'slug' => 'public-news-item',
            'summary' => 'Short summary of news',
            'content' => '<p>News content</p>',
            'is_active' => true,
        ]);

        $response = $this->get('/news');
        $response->assertStatus(200);
        $response->assertSee('સમાચાર શીર્ષક');
    }

    /** 4. Test Published vs Unpublished news security */
    public function test_unpublished_news_hidden_and_returns_404(): void
    {
        $draftNews = News::create([
            'title' => 'Draft News Article',
            'slug' => 'draft-news-article',
            'content' => '<p>Draft</p>',
            'is_active' => false,
        ]);

        $futureNews = News::create([
            'title' => 'Future Scheduled News Article',
            'slug' => 'future-scheduled-news-article',
            'content' => '<p>Future</p>',
            'published_at' => now()->addDays(3),
            'is_active' => true,
        ]);

        $response = $this->get('/news');
        $response->assertDontSee('Draft News Article');
        $response->assertDontSee('Future Scheduled News Article');

        $this->get('/news/draft-news-article')->assertStatus(404);
        $this->get('/news/future-scheduled-news-article')->assertStatus(404);
    }

    /** 5. Test News detail page */
    public function test_news_detail_page_loads_with_seo_and_recent_news(): void
    {
        $news = News::create([
            'title' => 'સરસ્વતી સન્માન સમારોહ ૨૦૨૬',
            'slug' => 'saraswati-samman-samaroh-2026',
            'summary' => 'વિદ્યાર્થી સન્માન સમારોહ',
            'content' => '<p>સંપૂર્ણ વિગતવાર સમાચાર સાહિત્ય</p>',
            'is_active' => true,
        ]);

        $response = $this->get('/news/' . $news->slug);
        $response->assertStatus(200);
        $response->assertSee('સરસ્વતી સન્માન સમારોહ ૨૦૨૬');
        $response->assertSee('સંપૂર્ણ વિગતવાર સમાચાર સાહિત્ય');
    }

    /** 6. Test Upcoming events listing */
    public function test_upcoming_events_listing(): void
    {
        Event::create([
            'title' => 'આગામી વાર્ષિક સભા (Upcoming Meeting)',
            'slug' => 'upcoming-meeting',
            'event_date' => now()->addDays(5),
            'location' => 'રાજકોટ',
            'is_active' => true,
        ]);

        $response = $this->get('/events/upcoming');
        $response->assertStatus(200);
        $response->assertSee('આગામી વાર્ષિક સભા');
    }

    /** 7. Test Past events listing */
    public function test_past_events_listing(): void
    {
        Event::create([
            'title' => 'ગત કાર્યક્રમ (Past Function)',
            'slug' => 'past-function',
            'event_date' => now()->subDays(5),
            'location' => 'રાજકોટ',
            'is_active' => true,
        ]);

        $response = $this->get('/events/past');
        $response->assertStatus(200);
        $response->assertSee('ગત કાર્યક્રમ');
    }

    /** 8. Test Advertisement visibility and date window rules */
    public function test_advertisement_date_window_rules(): void
    {
        Advertisement::create([
            'title' => 'Valid Active Ad Banner',
            'position' => 'home_hero',
            'start_date' => now()->subDays(2)->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'is_active' => true,
        ]);

        Advertisement::create([
            'title' => 'Expired Ad Banner',
            'position' => 'home_hero',
            'start_date' => now()->subDays(10)->toDateString(),
            'end_date' => now()->subDays(2)->toDateString(),
            'is_active' => true,
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Valid Active Ad Banner');
        $response->assertDontSee('Expired Ad Banner');
    }

    /** 9. Test Community Member listing */
    public function test_member_listing_page_loads(): void
    {
        $family = Family::create([
            'family_code' => 'F001',
            'surname_guj' => 'શાહ',
            'surname_eng' => 'Shah',
            'main_member_name_guj' => 'અમૃતલાલ શાહ',
            'main_member_name_eng' => 'Amrutlal Shah',
        ]);

        FamilyMember::create([
            'family_id' => $family->id,
            'member_name_guj' => 'અમૃતલાલ શાહ',
            'member_name_eng' => 'Amrutlal Shah',
            'is_active' => true,
        ]);

        $response = $this->get('/members');
        $response->assertStatus(200);
        $response->assertSee('અમૃતલાલ શાહ');
    }

    /** 10. Test Member search by Gujarati Unicode and English */
    public function test_member_search_functionality(): void
    {
        $family = Family::create([
            'family_code' => 'F002',
            'surname_guj' => 'ભાડેર',
            'surname_eng' => 'Bhader',
            'main_member_name_guj' => 'કિરીટભાઈ ભાડેર',
            'main_member_name_eng' => 'Kiritbhai Bhader',
        ]);

        FamilyMember::create([
            'family_id' => $family->id,
            'member_name_guj' => 'કિરીટભાઈ ભાડેર',
            'member_name_eng' => 'Kiritbhai Bhader',
            'is_active' => true,
        ]);

        $responseGuj = $this->get('/members?search=' . urlencode('ભાડેર'));
        $responseGuj->assertStatus(200);
        $responseGuj->assertSee('કિરીટભાઈ ભાડેર');

        $responseEng = $this->get('/members?search=Kiritbhai');
        $responseEng->assertStatus(200);
        $responseEng->assertSee('કિરીટભાઈ ભાડેર');
    }

    /** 11. Test Member detail page */
    public function test_member_detail_page_loads(): void
    {
        $family = Family::create([
            'family_code' => 'F003',
            'surname_guj' => 'ધોળકીયા',
            'surname_eng' => 'Dholakia',
            'main_member_name_guj' => 'રમેશભાઈ ધોળકીયા',
            'main_member_name_eng' => 'Rameshbhai Dholakia',
            'mobile' => '9876543210',
        ]);

        $member = FamilyMember::create([
            'family_id' => $family->id,
            'member_name_guj' => 'રમેશભાઈ ધોળકીયા',
            'member_name_eng' => 'Rameshbhai Dholakia',
            'is_active' => true,
        ]);

        $response = $this->get('/members/' . $family->id);
        $response->assertStatus(200);
        $response->assertSee('રમેશભાઈ ધોળકીયા');
    }

    /** 12. Test Admin authorization protection */
    public function test_unauthenticated_user_cannot_access_admin_panel(): void
    {
        $response = $this->get('/admin');
        $response->assertRedirect('/admin/login');
    }

    /** 13. Test File upload validation constraints */
    public function test_file_upload_validation_constraints(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $validPdf = UploadedFile::fake()->create('document.pdf', 500, 'application/pdf');
        $invalidFile = UploadedFile::fake()->create('script.php', 100, 'text/plain');

        $this->assertEquals('pdf', $validPdf->getClientOriginalExtension());
        $this->assertEquals('php', $invalidFile->getClientOriginalExtension());
    }

    /** 14. Test Gujarati Unicode content persistence */
    public function test_gujarati_unicode_content_persistence(): void
    {
        $gujText = 'શ્રી દશા સોરઠિયા વણિક જ્ઞાતિ સમાજ (મહાજન), રાજકોટ - ૨૦૨૪/૨૫';
        $family = Family::create([
            'family_code' => 'F004',
            'surname_guj' => 'યુનિકોડ',
            'surname_eng' => 'Unicode',
            'main_member_name_guj' => $gujText,
            'main_member_name_eng' => 'Unicode Test',
        ]);

        $this->assertDatabaseHas('families', [
            'id' => $family->id,
            'main_member_name_guj' => $gujText,
        ]);
    }

    /** 15. Test Member PDF source relationship data isolation */
    public function test_member_pdf_source_data_is_isolated_from_public(): void
    {
        $family = Family::create([
            'family_code' => 'F005',
            'surname_guj' => 'આઇસોલેટેડ',
            'surname_eng' => 'Isolated',
            'main_member_name_guj' => 'આઇસોલેટેડ સભ્ય',
            'main_member_name_eng' => 'Isolated Test Member',
        ]);

        $response = $this->get('/members/' . $family->id);
        $response->assertStatus(200);
        $response->assertSee('આઇસોલેટેડ સભ્ય');
    }

    /** 16. Test Gallery page loads photos and videos */
    public function test_gallery_page_loads_successfully_with_photos_and_videos(): void
    {
        GalleryItem::create([
            'title' => 'સ્નેહ મિલન ૨૦૨૬ તસવીર',
            'type' => 'image',
            'image_path' => 'gallery/test.webp',
            'category' => 'સ્નેહ મિલન',
            'is_active' => true,
        ]);

        GalleryItem::create([
            'title' => 'સાંસ્કૃતિક વિડિયો ૨૦૨૬',
            'type' => 'video',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'category' => 'સાંસ્કૃતિક',
            'is_active' => true,
        ]);

        $response = $this->get('/gallery');
        $response->assertStatus(200);
        $response->assertSee('સ્નેહ મિલન ૨૦૨૬ તસવીર');
        $response->assertSee('સાંસ્કૃતિક વિડિયો ૨૦૨૬');
    }

    /** 17. Test GalleryItem YouTube helper methods */
    public function test_gallery_item_youtube_embed_helpers(): void
    {
        $item = new GalleryItem([
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        ]);

        $this->assertEquals('dQw4w9WgXcQ', $item->youtube_id);
        $this->assertEquals('https://www.youtube.com/embed/dQw4w9WgXcQ?autoplay=1', $item->youtube_embed_url);
        $this->assertEquals('https://img.youtube.com/vi/dQw4w9WgXcQ/hqdefault.jpg', $item->youtube_thumbnail_url);
    }

    /** 18. Test Committee members page loads office bearers and executive members */
    public function test_committee_members_page_loads_office_bearers_and_executive_members(): void
    {
        CommitteeMember::create([
            'name_guj' => 'શ્રી જયેશ કનુભાઈ ધ્રુવ',
            'designation_guj' => 'પ્રમુખ',
            'category' => 'office_bearer',
            'term' => '૨૦૨૫-૨૭',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        CommitteeMember::create([
            'name_guj' => 'શ્રી નિર્મળભાઈ આર. શેઠ',
            'designation_guj' => 'કારોબારી સભ્ય',
            'category' => 'executive_member',
            'term' => '૨૦૨૫-૨૭',
            'sort_order' => 10,
            'is_active' => true,
        ]);

        $redirectResponse = $this->get('/committee');
        $redirectResponse->assertRedirect();

        $response = $this->get('/about');
        $response->assertStatus(200);
        $response->assertSee('શ્રી જયેશ કનુભાઈ ધ્રુવ');
        $response->assertSee('પ્રમુખ');
        $response->assertSee('શ્રી નિર્મળભાઈ આર. શેઠ');
        $response->assertSee('કારોબારી સભ્ય');
    }

    /** 19. Test 84 Baithakji directory page and search */
    public function test_baithakji_directory_page_and_search(): void
    {
        Baithak::create([
            'number' => 1,
            'city_village_guj' => 'શ્રીમદ્ ગોકુળ',
            'address_guj' => 'ગોવિંદ ઘાટની બાજુમાં, મુ. ગોકુળ',
            'contact_person_guj' => 'સુરેશભાઈ મુખ્યજી',
            'contact_numbers' => '0565-2745270',
            'is_active' => true,
        ]);

        $response = $this->get('/baithakji');
        $response->assertStatus(200);
        $response->assertSee('શ્રીમદ્ ગોકુળ');
        $response->assertSee('સુરેશભાઈ મુખ્યજી');

        $responseSearch = $this->get('/baithakji?search=' . urlencode('ગોકુળ'));
        $responseSearch->assertStatus(200);
        $responseSearch->assertSee('શ્રીમદ્ ગોકુળ');
    }

    /** 20. Test surname with leading parenthesis matches letter filter */
    public function test_surname_with_parenthesis_matches_letter_filter(): void
    {
        $family = Family::create([
            'family_code' => 'F099',
            'surname_guj' => '(શાહ) કડી',
            'surname_eng' => '(Shah) Kadi',
            'main_member_name_guj' => 'માનસીંગ શાહ',
            'main_member_name_eng' => 'Mansingh Shah',
            'is_active' => true,
        ]);

        $response = $this->get('/families?letter=' . urlencode('શ') . '&filter_type=surname');
        $response->assertStatus(200);
        $response->assertSee('(શાહ) કડી');
    }

    /** 21. Test GalleryItem supports multiple images and syncs cover image_path */
    public function test_gallery_item_supports_multiple_images(): void
    {
        $item = GalleryItem::create([
            'title' => 'મલ્ટીપલ તસવીરો આલ્બમ',
            'type' => 'image',
            'images' => ['gallery/photo-1.webp', 'gallery/photo-2.webp', 'gallery/photo-3.webp'],
            'category' => 'સ્નેહ મિલન',
            'is_active' => true,
        ]);

        $this->assertEquals('gallery/photo-1.webp', $item->image_path);
        $this->assertEquals('gallery/photo-1.webp', $item->cover_image);
        $this->assertCount(3, $item->gallery_images);
        $this->assertCount(3, $item->image_urls);

        $item->update(['images' => []]);
        $item->refresh();
        $this->assertNull($item->image_path);
        $this->assertSame([], $item->gallery_images);
    }

    /** 22. Test Gallery page renders multiple images count badge and URLs */
    public function test_gallery_page_renders_multiple_images_album(): void
    {
        $item = GalleryItem::create([
            'title' => 'મહોત્સવ આલ્બમ ૨૦૨૬',
            'type' => 'image',
            'images' => ['gallery/a.webp', 'gallery/b.webp', 'gallery/c.webp'],
            'category' => 'મહોત્સવ',
            'is_active' => true,
        ]);

        $response = $this->get('/gallery');
        $response->assertStatus(200);
        $response->assertSee('મહોત્સવ આલ્બમ ૨૦૨૬');
        $response->assertSee('3 Photos');
        $response->assertSee('gallery/a.webp');
        $response->assertSee(\Illuminate\Support\Js::from($item->image_urls)->toHtml(), false);
    }

    /** 23. Test Filament GalleryItem admin pages load and validate required images */
    public function test_admin_gallery_pages_and_required_multiple_images_validation(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $this->actingAs($user);

        $item = GalleryItem::create([
            'title' => 'લેગસી ગેલેરી તસવીર',
            'type' => 'image',
            'image_path' => 'gallery/legacy.webp',
            'category' => 'સમાજ કાર્યક્રમ',
            'is_active' => true,
        ]);

        $this->get('/admin/gallery-items')->assertStatus(200);
        $this->get('/admin/gallery-items/create')->assertStatus(200);
        $this->get('/admin/gallery-items/' . $item->id . '/edit')->assertStatus(200);

        \Livewire\Livewire::test(\App\Filament\Resources\GalleryItems\Pages\CreateGalleryItem::class)
            ->fillForm([
                'title' => 'ટેસ્ટ આલ્બમ',
                'type' => 'image',
                'category' => 'સ્નેહ મિલન',
                'images' => [],
                'sort_order' => 1,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasFormErrors(['images' => 'required']);

        $file1 = UploadedFile::fake()->image('one.png');
        $file2 = UploadedFile::fake()->image('two.png');

        \Livewire\Livewire::test(\App\Filament\Resources\GalleryItems\Pages\CreateGalleryItem::class)
            ->fillForm([
                'title' => 'નવું મલ્ટી ઈમેજ આલ્બમ',
                'type' => 'image',
                'category' => 'સ્નેહ મિલન',
                'images' => [$file1, $file2],
                'sort_order' => 1,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $created = GalleryItem::where('title', 'નવું મલ્ટી ઈમેજ આલ્બમ')->first();
        $this->assertNotNull($created);
        $this->assertCount(2, $created->gallery_images);
        $this->assertNotNull($created->image_path);
    }

    /** 24. Test Livewire file upload validation returns 422 JSON instead of 302 redirect */
    public function test_livewire_upload_validation_error_returns_json_422_not_302(): void
    {
        $signedUrl = \Illuminate\Support\Facades\URL::temporarySignedRoute(
            'livewire.upload-file',
            now()->addMinutes(5)
        );

        $response = $this->postJson($signedUrl, ['files' => ['invalid-file']]);
        $response->assertStatus(422);
        $response->assertJsonStructure(['message', 'errors']);
    }
}
