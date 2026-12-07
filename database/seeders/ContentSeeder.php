<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Starter content. Everything here is a PLACEHOLDER to be confirmed with EdyTech
 * (SRS section 27) and edited through the admin panel. Prices are deliberately null.
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->settings();
        $this->services();
        $this->faqs();
    }

    private function settings(): void
    {
        $defaults = [
            'company_name' => 'EdyTech',
            'phone' => '',
            'whatsapp_number' => '',
            'whatsapp_default_message' => 'Hello EdyTech, I would like to enquire about a repair.',
            'email' => '',
            'address' => '',
            'business_hours' => '',
            'hero_heading' => 'Expert device repair, done properly.',
            'hero_description' => 'Component-level diagnostics and repair for phones, laptops and more.',
            'hero_primary_cta_text' => 'Book a Repair',
            'hero_secondary_cta_text' => 'Explore Our Services',
            'default_seo_title' => 'EdyTech | Device Repair & Training',
            'default_seo_description' => 'Professional device repair, diagnostics and repair training.',
        ];

        foreach ($defaults as $key => $value) {
            // Never overwrite values an administrator has already edited.
            if (Setting::where('key', $key)->doesntExist()) {
                Setting::put($key, $value);
            }
        }
    }

    private function services(): void
    {
        $categories = [
            'Apple Device Repairs' => ['iPhone Repairs', 'iPad Repairs', 'MacBook Repairs'],
            'Motherboard & Microsoldering' => ['iPhone Motherboard Repair', 'Charging Circuit Repair'],
            'General Device Repairs' => ['Smartphone Repairs', 'Laptop Repairs'],
            'Data Recovery & Diagnostics' => ['Device Diagnostics', 'Data Recovery Assessment'],
        ];

        $order = 0;
        foreach ($categories as $categoryName => $services) {
            $category = ServiceCategory::firstOrCreate(
                ['slug' => Str::slug($categoryName)],
                ['name' => $categoryName, 'sort_order' => ++$order]
            );

            foreach ($services as $title) {
                Service::firstOrCreate(
                    ['slug' => Str::slug($title)],
                    [
                        'service_category_id' => $category->id,
                        'title' => $title,
                        'short_description' => "Placeholder description for {$title}. Replace in the admin panel.",
                        'is_published' => false, // staff publish once content is confirmed
                        'sort_order' => $order,
                    ]
                );
            }
        }
    }

    private function faqs(): void
    {
        $categories = ['General Questions', 'Repair Services', 'Pricing and Payments', 'Warranty', 'Booking and Collection'];

        foreach ($categories as $i => $name) {
            FaqCategory::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name, 'sort_order' => $i + 1]);
        }

        $general = FaqCategory::where('slug', 'booking-and-collection')->first();

        Faq::firstOrCreate(
            ['question' => 'How do I book a repair?'],
            [
                'faq_category_id' => $general->id,
                'answer' => 'Use the Book a Repair form on this website. You will receive a reference number and our team will contact you with the next steps.',
                'is_published' => false, // placeholder until EdyTech confirms wording
            ]
        );
    }
}
