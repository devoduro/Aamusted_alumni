<?php

namespace Tests\Feature;

use App\Models\HomeTile;
use App\Models\Member;
use App\Models\Story;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\DuesTestCase;

class HomePageTest extends DuesTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Schema::table('members', fn ($t) => $t->string('student_id')->nullable());
        (include base_path('database/migrations/2026_12_03_000002_create_stories_and_home_tiles.php'))->up();
        (include base_path('database/migrations/2026_12_03_000003_create_home_slides.php'))->up();
        // Keep route-model binding; skip only CSRF and the login/admin gates.
        $this->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class, \Illuminate\Auth\Middleware\Authenticate::class, \App\Http\Middleware\AdminMiddleware::class]);
    }

    public function test_membership_status_reveals_only_masked_name_and_status(): void
    {
        Member::forceCreate(['first_name' => 'Kwame', 'last_name' => 'Boateng', 'student_id' => 'ED/1234/15', 'is_verified' => true, 'is_active' => true, 'phone' => '0241112222']);
        Member::forceCreate(['first_name' => 'Ama', 'last_name' => 'Owusu', 'student_id' => 'ED/5555/15', 'is_verified' => false, 'is_active' => true]);

        $r = $this->postJson(route('membership.status'), ['student_id' => ' ed/1234/15 '])->assertOk()->assertJson(['status' => 'active', 'name' => 'K****']);
        $this->assertStringNotContainsString('Boateng', $r->getContent());
        $this->assertStringNotContainsString('0241112222', $r->getContent());
        $this->postJson(route('membership.status'), ['student_id' => 'ED/5555/15'])->assertJson(['status' => 'pending']);
        $this->postJson(route('membership.status'), ['student_id' => 'NOPE/0000/00'])->assertJson(['status' => 'not_found']);
        $this->postJson(route('membership.status'), ['student_id' => '!!'])->assertStatus(422);
    }

    public function test_admin_publishes_story_with_photo_and_drafts_stay_hidden(): void
    {
        Storage::fake('public');
        $this->post(route('admin.stories.store'), [
            'title' => 'Alumnus Donates', 'body' => "Para one\n\nPara two", 'is_published' => 1,
            'image' => UploadedFile::fake()->image('a.jpg'),
        ])->assertRedirect(route('admin.stories.index'));
        $this->post(route('admin.stories.store'), ['title' => 'Alumnus Donates', 'body' => 'x']);   // draft, same title

        $this->assertSame(['alumnus-donates', 'alumnus-donates-2'], Story::orderBy('id')->pluck('slug')->all());
        Storage::disk('public')->assertExists(Story::first()->image_path);
        $this->assertSame(1, Story::live()->count());
        $this->get(route('stories.show', 'alumnus-donates'))->assertOk()->assertSee('Para two');
        $this->get(route('stories.show', 'alumnus-donates-2'))->assertNotFound();
    }

    public function test_tile_links_must_be_internal_paths_or_http_urls(): void
    {
        $this->post(route('admin.tiles.store'), ['title' => 'Bad', 'url' => 'javascript:alert(1)'])->assertSessionHasErrors('url');
        $this->post(route('admin.tiles.store'), ['title' => 'Good', 'url' => '/executives', 'is_active' => 1])->assertRedirect(route('admin.tiles.index'));
        $this->assertTrue(HomeTile::where('title', 'Good')->exists());
    }

    public function test_admin_manages_slider_slides_with_validated_links(): void
    {
        Storage::fake('public');
        $this->post(route('admin.slides.store'), ['title' => 'Graduation 2026', 'subtitle' => 'Congrats', 'link_label' => 'Read', 'link_url' => 'javascript:alert(1)'])->assertSessionHasErrors('link_url');
        $this->post(route('admin.slides.store'), ['title' => 'No label', 'link_url' => '/stories'])->assertSessionHasErrors('link_label');
        $this->post(route('admin.slides.store'), [
            'title' => 'Graduation 2026', 'link_label' => 'Read', 'link_url' => '/stories', 'is_active' => 1,
            'image' => UploadedFile::fake()->image('b.jpg', 1600, 600),
        ])->assertRedirect(route('admin.slides.index'));

        $slide = \App\Models\HomeSlide::where('title', 'Graduation 2026')->firstOrFail();
        Storage::disk('public')->assertExists($slide->image_path);
        $this->delete(route('admin.slides.destroy', $slide))->assertRedirect();
        Storage::disk('public')->assertMissing($slide->image_path);
        $this->assertDatabaseMissing('home_slides', ['id' => $slide->id]);
    }
}
