<?php

namespace App\Support;

/**
 * The editable website settings, grouped for the admin screen.
 *
 * Only keys listed here can be written through the settings form, so the form
 * can never be used to set arbitrary settings. Secrets (database credentials,
 * mail passwords, API keys) do NOT belong here; they stay in .env (SRS 12.14).
 */
class SettingsSchema
{
    /**
     * @return array<string, array{title: string, fields: array<string, array{label: string, type: string, rules: array<int,string>, help?: string}>}>
     */
    public static function groups(): array
    {
        return [
            'branding' => [
                'title' => 'Branding & Identity',
                'fields' => [
                    'header_logo' => ['label' => 'Header logo', 'type' => 'file', 'rules' => ['nullable'], 'help' => 'PNG, JPG or WebP. Recommended: transparent PNG, up to 2 MB.'],
                    'footer_logo' => ['label' => 'Footer logo', 'type' => 'file', 'rules' => ['nullable'], 'help' => 'PNG, JPG or WebP. Recommended: transparent PNG, up to 2 MB.'],
                    'favicon' => ['label' => 'Favicon', 'type' => 'file', 'rules' => ['nullable'], 'help' => 'PNG or ICO, up to 1 MB. A square image works best.'],
                    'footer_signature' => ['label' => 'Footer signature', 'type' => 'file', 'rules' => ['nullable'], 'help' => 'Optional signature image in PNG, JPG or WebP format, up to 1 MB.'],
                ],
            ],
            'about' => [
                'title' => 'About EdyTech',
                'fields' => [
                    'about_heading' => ['label' => 'About heading', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:160']],
                    'about_description' => ['label' => 'About introduction', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:600']],
                    'about_story' => ['label' => 'Our story / approach', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:1200']],
                    'about_timeline' => ['label' => 'Company history timeline', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:5000'], 'help' => 'One milestone per line: Stage | What happened. Use verified years only; you can write a stage such as "The early days" if the exact year is unknown.'],
                    'team_intro' => ['label' => 'Team introduction', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:1000']],
                    'about_image' => ['label' => 'Main About photo', 'type' => 'file', 'rules' => ['nullable'], 'help' => 'A clear photo of the workshop, technician or repair bench. JPG, PNG or WebP, up to 3 MB.'],
                    'about_story_image' => ['label' => 'Our Story section photo', 'type' => 'file', 'rules' => ['nullable'], 'help' => 'A separate image displayed beside the Our Story text. JPG, PNG or WebP, up to 3 MB.'],
                    'workshop_image' => ['label' => 'Workshop / microsoldering photo', 'type' => 'file', 'rules' => ['nullable'], 'help' => 'A real photo of motherboard-level repair work. JPG, PNG or WebP, up to 3 MB.'],
                    'training_image' => ['label' => 'Training photo', 'type' => 'file', 'rules' => ['nullable'], 'help' => 'A real photo from a microsoldering training session. JPG, PNG or WebP, up to 3 MB.'],
                ],
            ],
            'company' => [
                'title' => 'Company',
                'fields' => [
                    'company_name' => ['label' => 'Company name', 'type' => 'text', 'rules' => ['required', 'string', 'max:120']],
                    'business_hours' => ['label' => 'Business hours', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:500'], 'help' => 'One line per day or range.'],
                ],
            ],
            'contact' => [
                'title' => 'Contact details',
                'fields' => [
                    'phone' => ['label' => 'Phone number', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:40']],
                    'email' => ['label' => 'Public email address', 'type' => 'email', 'rules' => ['nullable', 'email', 'max:190']],
                    'address' => ['label' => 'Business address', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:500']],
                ],
            ],
            'whatsapp' => [
                'title' => 'WhatsApp',
                'fields' => [
                    'whatsapp_number' => ['label' => 'WhatsApp number', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+()\-\s]*$/'], 'help' => 'Include the country code, e.g. +233 24 000 0000.'],
                    'whatsapp_default_message' => ['label' => 'Default message', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:300']],
                ],
            ],
            'homepage' => [
                'title' => 'Homepage hero',
                'fields' => [
                    'homepage_hero_image' => ['label' => 'Homepage hero image', 'type' => 'file', 'rules' => ['nullable'], 'help' => 'This image is used only in the homepage hero. Recommended landscape photo, JPG, PNG or WebP, up to 5 MB.'],
                    'hero_heading' => ['label' => 'Heading', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:160']],
                    'hero_description' => ['label' => 'Description', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:400']],
                    'hero_primary_cta_text' => ['label' => 'Primary button text', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:40']],
                    'hero_secondary_cta_text' => ['label' => 'Secondary button text', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:40']],
                ],
            ],
            'seo' => [
                'title' => 'Default SEO',
                'fields' => [
                    'default_seo_title' => ['label' => 'Default page title', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:190']],
                    'default_seo_description' => ['label' => 'Default meta description', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:320']],
                ],
            ],
            'analytics' => [
                'title' => 'Analytics',
                'fields' => [
                    'analytics_measurement_id' => ['label' => 'Google Analytics 4 measurement ID (e.g. G-ABC123XYZ). Leave empty for no tracking.', 'type' => 'text', 'rules' => ['nullable', 'regex:/^G-[A-Z0-9]{4,15}$/']],
                ],
            ],
            'footer' => [
                'title' => 'Website Footer',
                'fields' => [
                    'footer_tagline' => ['label' => 'Footer tagline', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:180']],
                    'footer_about' => ['label' => 'About text', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:600']],
                    'footer_services_heading' => ['label' => 'Services column heading', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:80']],
                    'footer_service_1_label' => ['label' => 'Service link 1 label', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:60']],
                    'footer_service_1_url' => ['label' => 'Service link 1 URL', 'type' => 'url', 'rules' => ['nullable', 'url:http,https', 'max:255']],
                    'footer_service_2_label' => ['label' => 'Service link 2 label', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:60']],
                    'footer_service_2_url' => ['label' => 'Service link 2 URL', 'type' => 'url', 'rules' => ['nullable', 'url:http,https', 'max:255']],
                    'footer_service_3_label' => ['label' => 'Service link 3 label', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:60']],
                    'footer_service_3_url' => ['label' => 'Service link 3 URL', 'type' => 'url', 'rules' => ['nullable', 'url:http,https', 'max:255']],
                    'footer_company_heading' => ['label' => 'Company links heading', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:80']],
                    'footer_contact_heading' => ['label' => 'Contact column heading', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:80']],
                    'footer_link_1_label' => ['label' => 'Quick link 1 label', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:60']],
                    'footer_link_1_url' => ['label' => 'Quick link 1 URL', 'type' => 'url', 'rules' => ['nullable', 'url:http,https', 'max:255']],
                    'footer_link_2_label' => ['label' => 'Quick link 2 label', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:60']],
                    'footer_link_2_url' => ['label' => 'Quick link 2 URL', 'type' => 'url', 'rules' => ['nullable', 'url:http,https', 'max:255']],
                    'footer_link_3_label' => ['label' => 'Quick link 3 label', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:60']],
                    'footer_link_3_url' => ['label' => 'Quick link 3 URL', 'type' => 'url', 'rules' => ['nullable', 'url:http,https', 'max:255']],
                    'footer_link_4_label' => ['label' => 'Quick link 4 label', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:60']],
                    'footer_link_4_url' => ['label' => 'Quick link 4 URL', 'type' => 'url', 'rules' => ['nullable', 'url:http,https', 'max:255']],
                    'footer_facebook_url' => ['label' => 'Facebook URL', 'type' => 'url', 'rules' => ['nullable', 'url:http,https', 'max:255']],
                    'footer_instagram_url' => ['label' => 'Instagram URL', 'type' => 'url', 'rules' => ['nullable', 'url:http,https', 'max:255']],
                    'footer_tiktok_url' => ['label' => 'TikTok URL', 'type' => 'url', 'rules' => ['nullable', 'url:http,https', 'max:255']],
                    'footer_youtube_url' => ['label' => 'YouTube URL', 'type' => 'url', 'rules' => ['nullable', 'url:http,https', 'max:255']],
                    'footer_copyright_text' => ['label' => 'Copyright text', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:180']],
                ],
            ],
            'notifications' => [
                'title' => 'Notifications',
                'fields' => [
                    'notification_email' => ['label' => 'Staff alert email', 'type' => 'email', 'rules' => ['nullable', 'email', 'max:190'], 'help' => 'New bookings and contact messages are sent here. Falls back to the public email address if empty.'],
                    'booking_confirmation_message' => ['label' => 'Booking confirmation message', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:1000'], 'help' => 'Shown in the confirmation email sent to customers who gave an email address.'],
                ],
            ],
        ];
    }

    /**
     * Safe starter copy for the settings form. Real contact details, social accounts,
     * staff profiles and uploaded brand assets are intentionally left for the owner.
     *
     * @return array<string, string>
     */
    public static function defaults(): array
    {
        return [
            'about_heading' => 'Phone repair, motherboard expertise and practical microsoldering training',
            'about_description' => 'EdyTech is focused on professional smartphone repair, careful diagnostics and advanced motherboard-level work. We believe every repair should begin with understanding the fault and explaining the available options clearly.',
            'about_story' => 'Our approach combines practical repair experience, structured fault-finding and a commitment to continuous learning. From common smartphone issues to complex board-level faults, we aim to work carefully, communicate honestly and treat every device with respect. We also share technical knowledge through practical, face-to-face microsoldering training.',
            'about_timeline' => 'Our starting point|A commitment to careful phone repair, clear communication and treating every device with respect.\nGrowing our technical focus|Developing deeper skills in phone diagnostics, motherboard-level troubleshooting and microsoldering.\nSharing knowledge|Extending our work beyond repairs through practical microsoldering training.\nLooking ahead|Continuing to improve our methods, invest in knowledge and deliver a professional customer experience.',
            'team_intro' => 'Our work is guided by technical curiosity, patience and attention to detail. From diagnosis and repair to training and customer care, each role contributes to a professional experience.',
            'company_name' => 'EdyTech',
            'hero_heading' => 'Precision phone repairs. Advanced motherboard solutions.',
            'hero_description' => 'From everyday smartphone faults to complex motherboard-level issues, EdyTech combines careful diagnostics, skilled repair work and practical technical training.',
            'hero_primary_cta_text' => 'Book a Repair',
            'hero_secondary_cta_text' => 'Explore Our Services',
            'default_seo_title' => 'EdyTech | Smartphone Repair, Microsoldering & Training',
            'default_seo_description' => 'EdyTech provides smartphone diagnostics and repairs, iPhone motherboard-level services, precision microsoldering and practical face-to-face microsoldering training.',
            'footer_tagline' => 'Precision. Practical expertise. Better repairs.',
            'footer_about' => 'EdyTech focuses on smartphone repair, motherboard-level diagnostics and precision microsoldering. We also offer a three-month, face-to-face microsoldering training programme, with the tools and equipment provided.',
            'footer_services_heading' => 'Repair & Training',
            'footer_service_1_label' => 'Phone Repairs',
            'footer_service_2_label' => 'Motherboard & Microsoldering',
            'footer_service_3_label' => 'Microsoldering Training',
            'footer_company_heading' => 'Explore EdyTech',
            'footer_contact_heading' => 'Contact EdyTech',
            'footer_link_1_label' => 'Home',
            'footer_link_2_label' => 'About Us',
            'footer_link_3_label' => 'FAQs',
            'footer_link_4_label' => 'Contact Us',
            'footer_copyright_text' => 'EdyTech. All rights reserved.',
            'whatsapp_default_message' => 'Hello EdyTech, I would like to make an enquiry.',
            'booking_confirmation_message' => 'Thank you for choosing EdyTech. We have received your repair booking request. Our team will review the details and contact you to discuss the next steps. Please wait for confirmation before visiting the workshop.',
        ];
    }

    /** @return array<string, array<int,string>> key => validation rules */
    public static function rules(): array
    {
        $rules = [];
        foreach (self::groups() as $group) {
            foreach ($group['fields'] as $key => $field) {
                if ($field['type'] !== 'file') {
                    $rules[$key] = $field['rules'];
                }
            }
        }

        return $rules;
    }

    /** @return array<string,string> key => group name */
    public static function groupOf(): array
    {
        $map = [];
        foreach (self::groups() as $name => $group) {
            foreach (array_keys($group['fields']) as $key) {
                $map[$key] = $name;
            }
        }

        return $map;
    }
}
