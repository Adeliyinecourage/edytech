<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function service(array $overrides = []): Service
    {
        $category = ServiceCategory::firstOrCreate(['slug' => 'apple'], ['name' => 'Apple']);

        return Service::create(array_merge([
            'service_category_id' => $category->id,
            'title' => 'iPhone Repairs',
            'slug' => 'iphone-repairs',
            'short_description' => 'Fixes for iPhones.',
            'is_published' => true,
        ], $overrides));
    }

    public function test_core_public_pages_load(): void
    {
        foreach (['home', 'services.index', 'faqs.index', 'booking.create', 'contact.create'] as $route) {
            $this->get(route($route))->assertOk();
        }
    }

    public function test_published_service_is_visible_and_unpublished_is_not(): void
    {
        $this->service();
        $this->service(['title' => 'Secret', 'slug' => 'secret', 'is_published' => false]);

        $this->get(route('services.show', 'iphone-repairs'))->assertOk()->assertSee('iPhone Repairs');
        $this->get(route('services.show', 'secret'))->assertNotFound();
        $this->get(route('services.index'))->assertSee('iPhone Repairs')->assertDontSee('Secret');
    }

    public function test_archived_service_is_not_public(): void
    {
        $this->service()->delete();

        $this->get(route('services.show', 'iphone-repairs'))->assertNotFound();
    }

    public function test_only_published_faqs_are_listed(): void
    {
        $cat = FaqCategory::create(['name' => 'General', 'slug' => 'general']);
        Faq::create(['faq_category_id' => $cat->id, 'question' => 'Visible question?', 'answer' => 'Yes.', 'is_published' => true]);
        Faq::create(['faq_category_id' => $cat->id, 'question' => 'Draft question?', 'answer' => 'No.', 'is_published' => false]);

        $this->get(route('faqs.index'))->assertSee('Visible question?')->assertDontSee('Draft question?');
    }

    public function test_only_approved_testimonials_appear_on_homepage(): void
    {
        Testimonial::create(['display_name' => 'Approved Person', 'feedback' => 'Great work', 'is_approved' => true]);
        Testimonial::create(['display_name' => 'Pending Person', 'feedback' => 'Unreviewed', 'is_approved' => false]);

        $this->get(route('home'))->assertSee('Approved Person')->assertDontSee('Pending Person');
    }

    public function test_contact_form_stores_message(): void
    {
        $this->post(route('contact.store'), [
            'name' => 'Test', 'email' => 'test@example.com', 'subject' => 'Hello', 'message' => 'A message long enough.',
        ])->assertRedirect(route('contact.create'));

        $this->assertDatabaseHas('contact_messages', ['email' => 'test@example.com']);
    }

    public function test_user_content_is_escaped(): void
    {
        $this->service(['short_description' => '<script>alert(1)</script>']);

        $this->get(route('services.index'))->assertDontSee('<script>alert(1)</script>', false);
    }
}
