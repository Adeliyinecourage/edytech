<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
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
            'service_category_id' => $category->id, 'title' => 'iPhone Repairs', 'slug' => 'iphone-repairs',
            'short_description' => 'Fixes for iPhones.', 'is_published' => true,
        ], $overrides));
    }

    /** @return array<int, array<string,mixed>> every JSON-LD block on the page, decoded */
    private function jsonLd(string $html): array
    {
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $matches);

        return array_map(fn ($json) => json_decode($json, true, 512, JSON_THROW_ON_ERROR), $matches[1]);
    }

    public function test_sitemap_lists_public_pages_and_published_services_only(): void
    {
        $this->service();
        $this->service(['title' => 'Draft Thing', 'slug' => 'draft-thing', 'is_published' => false]);
        $this->service(['title' => 'Old Thing', 'slug' => 'old-thing'])->delete();

        $response = $this->get(route('sitemap'))->assertOk();
        $this->assertStringContainsString('application/xml', $response->headers->get('Content-Type'));

        $xml = simplexml_load_string($response->getContent());
        $this->assertNotFalse($xml, 'sitemap must be valid XML');

        $body = $response->getContent();
        foreach ([route('home'), route('services.show', 'iphone-repairs'), route('legal.show', 'privacy'), route('faqs.index')] as $url) {
            $this->assertStringContainsString("<loc>{$url}</loc>", $body);
        }
        foreach (['draft-thing', 'old-thing', '/admin', 'thank-you'] as $hidden) {
            $this->assertStringNotContainsString($hidden, $body);
        }
    }

    public function test_robots_blocks_everything_outside_production(): void
    {
        $this->get(route('robots'))
            ->assertOk()
            ->assertSee('Disallow: /', false)
            ->assertDontSee('Sitemap:', false);
    }

    public function test_robots_in_production_hides_admin_and_points_to_the_sitemap(): void
    {
        $this->app['env'] = 'production';

        $response = $this->get(route('robots'))->assertOk();

        $response->assertSee('Disallow: /admin', false)
            ->assertSee('Sitemap: '.route('sitemap'), false);
        $this->assertStringNotContainsString("Disallow: /\n", $response->getContent());
    }

    public function test_homepage_has_organization_data_and_local_business_only_with_an_address(): void
    {
        Setting::put('company_name', 'EdyTech');
        $blocks = $this->jsonLd($this->get(route('home'))->getContent());
        $this->assertSame('Organization', $blocks[0]['@type']);
        $this->assertSame('EdyTech', $blocks[0]['name']);
        $this->assertArrayNotHasKey('address', $blocks[0]);

        Setting::put('address', "12 Example Street\nAccra");
        Setting::put('phone', '+233 24 000 0000');
        $blocks = $this->jsonLd($this->get(route('home'))->getContent());
        $this->assertSame('LocalBusiness', $blocks[0]['@type']);
        $this->assertSame('12 Example Street Accra', $blocks[0]['address']['streetAddress']);
        $this->assertSame('+233 24 000 0000', $blocks[0]['telephone']);
    }

    public function test_structured_data_cannot_break_out_of_its_script_tag(): void
    {
        Setting::put('company_name', 'Evil</script><script>alert(1)</script>');

        $html = $this->get(route('home'))->getContent();

        $this->assertStringNotContainsString('</script><script>alert(1)', $html);
        $blocks = $this->jsonLd($html);
        $this->assertSame('Evil</script><script>alert(1)</script>', $blocks[0]['name']);
    }

    public function test_service_page_has_service_and_breadcrumb_data_without_invented_prices(): void
    {
        $this->service(['starting_price' => 150]);

        $blocks = $this->jsonLd($this->get(route('services.show', 'iphone-repairs'))->getContent());
        $types = array_column($blocks, '@type');

        $this->assertContains('Service', $types);
        $this->assertContains('BreadcrumbList', $types);
        $service = $blocks[array_search('Service', $types, true)];
        $this->assertArrayNotHasKey('offers', $service);
        $this->assertSame('iPhone Repairs', $service['name']);
    }

    public function test_faq_page_data_contains_only_published_questions(): void
    {
        $cat = FaqCategory::create(['name' => 'General', 'slug' => 'general']);
        Faq::create(['faq_category_id' => $cat->id, 'question' => 'Shown?', 'answer' => 'Yes.', 'is_published' => true]);
        Faq::create(['faq_category_id' => $cat->id, 'question' => 'Hidden?', 'answer' => 'No.', 'is_published' => false]);

        $blocks = $this->jsonLd($this->get(route('faqs.index'))->getContent());

        $this->assertCount(1, $blocks);
        $this->assertSame('FAQPage', $blocks[0]['@type']);
        $this->assertSame(['Shown?'], array_column($blocks[0]['mainEntity'], 'name'));
    }

    public function test_faq_page_has_no_structured_data_when_there_are_no_questions(): void
    {
        $this->assertSame([], $this->jsonLd($this->get(route('faqs.index'))->getContent()));
    }

    public function test_thank_you_pages_are_noindex_and_normal_pages_are_not(): void
    {
        $this->withSession(['booking_reference' => 'EDY-2026-00001'])
            ->get(route('booking.thanks'))->assertOk()->assertSee('noindex', false);

        $this->withSession(['training_application_reference' => 'ET-TRN-2612-ABC123'])
            ->get(route('training.apply.thanks'))->assertOk()->assertSee('noindex', false);

        $this->get(route('home'))->assertDontSee('noindex', false);
    }
}
