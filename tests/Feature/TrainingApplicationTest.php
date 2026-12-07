<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\TrainingApplication;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrainingApplicationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'full_name' => 'Yaw Owusu',
            'email' => 'yaw@example.com',
            'phone' => '+233 24 000 0000',
            'location' => 'Accra',
            'experience_level' => 'beginner',
            'motivation' => 'I want to learn board-level phone repair properly.',
            'availability' => 'Weekdays',
        ], $overrides);
    }

    private function staff(string $role): User
    {
        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    private function application(array $overrides = []): TrainingApplication
    {
        return TrainingApplication::create(array_merge([
            'reference' => 'ET-TRN-2612-ABC123',
            'full_name' => 'Yaw Owusu', 'email' => 'yaw@example.com', 'phone' => '0240000000',
            'experience_level' => 'beginner', 'motivation' => 'I want to learn board-level repair.',
            'status' => 'pending',
        ], $overrides));
    }

    public function test_public_pages_load(): void
    {
        $this->get(route('training.apply'))->assertOk();
        $this->get(route('about'))->assertOk();
    }

    public function test_valid_application_is_saved_and_reference_shown_once(): void
    {
        $this->post(route('training.apply.store'), $this->payload())->assertRedirect(route('training.apply.thanks'));

        $application = TrainingApplication::firstOrFail();
        $this->assertMatchesRegularExpression('/^ET-TRN-\d{4}-[A-Z0-9]{6}$/', $application->reference);
        $this->assertSame('pending', $application->status);

        $this->get(route('training.apply.thanks'))->assertOk()->assertSee($application->reference);
    }

    public function test_thank_you_page_needs_a_fresh_submission(): void
    {
        $this->get(route('training.apply.thanks'))->assertNotFound();
    }

    public function test_honeypot_and_validation_block_bad_submissions(): void
    {
        $this->post(route('training.apply.store'), $this->payload(['website' => 'http://spam.example']))
            ->assertSessionHasErrors('website');
        $this->post(route('training.apply.store'), $this->payload(['experience_level' => 'wizard', 'motivation' => 'short']))
            ->assertSessionHasErrors(['experience_level', 'motivation']);

        $this->assertDatabaseCount('training_applications', 0);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('admin.training-applications.index'))->assertRedirect(route('admin.login'));
    }

    public function test_only_roles_with_the_permission_can_view_applications(): void
    {
        $application = $this->application();

        foreach (['Training Manager', 'Administrator', 'Super Administrator'] as $role) {
            $user = $this->staff($role);
            $this->actingAs($user)->get(route('admin.training-applications.index'))->assertOk()->assertSee('ET-TRN-2612-ABC123');
            $this->actingAs($user)->get(route('admin.training-applications.show', $application))->assertOk();
        }

        foreach (['Content Manager', 'Repair Manager', 'Support Staff'] as $role) {
            $user = $this->staff($role);
            $this->actingAs($user)->get(route('admin.training-applications.index'))->assertForbidden();
            $this->actingAs($user)->get(route('admin.training-applications.show', $application))->assertForbidden();
        }
    }

    public function test_status_update_is_saved_validated_and_audited(): void
    {
        $application = $this->application();
        $manager = $this->staff('Training Manager');

        $this->actingAs($manager)->put(route('admin.training-applications.update', $application), [
            'status' => 'accepted', 'admin_notes' => 'Great fit.',
        ])->assertRedirect();

        $this->assertSame('accepted', $application->fresh()->status);
        $this->assertSame('Great fit.', $application->fresh()->admin_notes);
        $this->assertDatabaseHas('activity_logs', ['action' => 'training_application.updated', 'user_id' => $manager->id]);

        $this->actingAs($manager)->put(route('admin.training-applications.update', $application), ['status' => 'bogus'])
            ->assertSessionHasErrors('status');
    }

    public function test_applicant_details_never_appear_on_public_pages(): void
    {
        $this->application(['full_name' => 'PRIVATE-APPLICANT-NAME']);

        foreach (['home', 'services.index', 'faqs.index', 'about', 'training.apply'] as $route) {
            $this->get(route($route))->assertDontSee('PRIVATE-APPLICANT-NAME');
        }
    }

    public function test_footer_and_social_links_must_be_http_or_https(): void
    {
        $admin = $this->staff('Administrator');

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'company_name' => 'EdyTech',
            'footer_facebook_url' => 'javascript:alert(1)',
            'footer_link_1_url' => 'https://example.com/page',
        ])->assertSessionHasErrors('footer_facebook_url')->assertSessionDoesntHaveErrors('footer_link_1_url');
    }
}
