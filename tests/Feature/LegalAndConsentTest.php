<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LegalAndConsentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    private function staff(string $role): User
    {
        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    public function test_legal_pages_load_with_starter_text_before_anything_is_saved(): void
    {
        $this->get(route('legal.show', 'privacy'))->assertOk()->assertSee('Privacy Policy')->assertSee('respects your privacy')->assertDontSee('[Add date]')->assertDontSee('{{', false);
        $this->get(route('legal.show', 'terms'))->assertOk()->assertSee('Terms');
        $this->get(route('legal.show', 'cookies'))->assertOk()->assertSee('Cookie Policy');
    }

    public function test_unknown_legal_page_is_not_found_and_old_urls_redirect(): void
    {
        $this->get('/legal/secrets')->assertNotFound();

        $this->get('/privacy-policy')->assertRedirect(route('legal.show', 'privacy'));
        $this->get('/terms-and-conditions')->assertRedirect(route('legal.show', 'terms'));
        $this->get('/cookie-policy')->assertRedirect(route('legal.show', 'cookies'));
    }

    public function test_footer_links_to_legal_pages(): void
    {
        $this->get(route('home'))->assertSee(route('legal.show', 'cookies'), false);
    }

    public function test_preferences_button_only_appears_when_analytics_is_configured(): void
    {
        $this->get(route('home'))->assertDontSee('data-cc="show-preferencesModal"', false);

        Setting::put('analytics_measurement_id', 'G-ABC123XYZ', 'analytics');
        $this->get(route('home'))->assertSee('data-cc="show-preferencesModal"', false);
    }

    public function test_only_roles_with_the_permission_can_edit_legal_pages(): void
    {
        foreach (['Administrator', 'Super Administrator'] as $role) {
            $this->actingAs($this->staff($role))->get(route('admin.legal-pages.index'))->assertOk();
            $this->actingAs($this->staff($role))->get(route('admin.legal-pages.edit', 'privacy'))->assertOk();
        }

        foreach (['Content Manager', 'Repair Manager', 'Support Staff', 'Training Manager'] as $role) {
            $this->actingAs($this->staff($role))->get(route('admin.legal-pages.index'))->assertForbidden();
        }

        auth()->logout();
        $this->get(route('admin.legal-pages.index'))->assertRedirect(route('admin.login'));
    }

    public function test_editing_a_legal_page_updates_the_public_page_and_is_audited(): void
    {
        $admin = $this->staff('Administrator');
        $text = "Last updated: 8 December 2026\n\nThis is our real privacy policy, with enough words to pass validation.";

        $this->actingAs($admin)->put(route('admin.legal-pages.update', 'privacy'), ['content' => $text])->assertRedirect(route('admin.legal-pages.index'));

        $this->assertSame($text, Setting::get('legal_privacy_content'));
        auth()->logout();
        $this->get(route('legal.show', 'privacy'))->assertSee('This is our real privacy policy');

        $log = ActivityLog::where('action', 'legal_page.updated')->firstOrFail();
        $this->assertSame('privacy', $log->properties['page']);
        $this->assertStringNotContainsString('real privacy policy', json_encode($log->properties));
    }

    public function test_legal_content_is_validated_and_unknown_pages_cannot_be_written(): void
    {
        $admin = $this->staff('Administrator');

        $this->actingAs($admin)->put(route('admin.legal-pages.update', 'privacy'), ['content' => 'too short'])->assertSessionHasErrors('content');
        $this->actingAs($admin)->put(route('admin.legal-pages.update', 'nonsense'), ['content' => str_repeat('x', 80)])->assertNotFound();

        $this->assertNull(Setting::where('key', 'like', 'legal_nonsense%')->first());
    }

    public function test_html_in_legal_content_is_shown_as_text_never_executed(): void
    {
        Setting::put('legal_terms_content', "Hello <script>alert('xss')</script> <img src=x onerror=alert(1)> and more words to be long.", 'legal');

        $response = $this->get(route('legal.show', 'terms'))->assertOk();

        $response->assertDontSee("<script>alert('xss')</script>", false);
        $response->assertDontSee('<img src=x', false);
        $response->assertSee('&lt;script&gt;', false);
    }

    public function test_markdown_renders_headings_lists_and_keeps_line_breaks(): void
    {
        Setting::put('legal_terms_content', "## Our promise\n\n- first item\n- second item\n\nline one\nline two and enough words.", 'legal');

        $this->get(route('legal.show', 'terms'))->assertOk()
            ->assertSee('<h2>Our promise</h2>', false)
            ->assertSee('<li>first item</li>', false)
            ->assertSee("line one<br />\nline two", false);
    }

    public function test_tokens_are_filled_and_dangerous_links_are_not_rendered(): void
    {
        Setting::put('company_name', 'Acme Fix', 'company');
        Setting::put('email', 'hello@acme.test', 'contact');
        Setting::put('legal_privacy_content', "{{company}} policy.\n\n{{contact_details}}\n\n[bad](javascript:alert(1)) and more words here.", 'legal');

        $response = $this->get(route('legal.show', 'privacy'))->assertOk();

        $response->assertSee('Acme Fix policy.')->assertSee('Email: hello@acme.test');
        $response->assertDontSee('javascript:alert', false);
    }

    public function test_admin_sees_which_pages_are_still_starter_text(): void
    {
        $admin = $this->staff('Administrator');
        Setting::put('legal_privacy_content', str_repeat('Reviewed text. ', 10), 'legal');

        $this->actingAs($admin)->get(route('admin.legal-pages.index'))
            ->assertOk()
            ->assertSee('Edited by your team')
            ->assertSee('Starter text');
    }

    public function test_consent_config_is_present_only_when_analytics_is_configured_and_never_in_admin(): void
    {
        $this->get(route('home'))->assertDontSee('edyConsent', false);

        Setting::put('analytics_measurement_id', 'G-ABC123XYZ', 'analytics');
        $this->get(route('home'))->assertSee('window.edyConsent', false)->assertSee('G-ABC123XYZ', false);
        // Google's script is added by JS after consent, never written into the HTML.
        $this->get(route('home'))->assertDontSee('googletagmanager.com', false);

        $this->actingAs($this->staff('Administrator'))->get(route('admin.dashboard'))
            ->assertDontSee('window.edyConsent', false);
    }

    public function test_an_invalid_measurement_id_is_ignored(): void
    {
        Setting::put('analytics_measurement_id', '<script>x</script>', 'analytics');
        $this->get(route('home'))->assertDontSee('edyConsent', false);
    }

    public function test_cookie_policy_describes_analytics_only_when_it_is_on(): void
    {
        $this->get(route('legal.show', 'cookies'))->assertSee('does not run any analytics');

        Setting::put('analytics_measurement_id', 'G-ABC123XYZ', 'analytics');
        $this->get(route('legal.show', 'cookies'))->assertSee('Google Analytics')->assertDontSee('does not run any analytics');
    }

    public function test_no_tracking_script_is_present_in_the_html_by_default(): void
    {
        foreach (['home', 'services.index', 'faqs.index', 'contact.create'] as $route) {
            $this->get(route($route))
                ->assertDontSee('googletagmanager.com', false)
                ->assertDontSee('google-analytics.com', false)
                ->assertDontSee('connect.facebook.net', false);
        }
    }
}
