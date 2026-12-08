<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Str;

/**
 * Single source of truth for the legal pages: which pages exist, their starter
 * text, and how stored text is turned into safe HTML.
 *
 * Stored text is Markdown. Raw HTML is escaped, unsafe links are dropped, and
 * single line breaks are kept so older plain-text content still looks right.
 * Tokens {{company}}, {{contact_details}} and {{updated}} are filled at render.
 */
class LegalPages
{
    public const PAGES = [
        'privacy' => ['title' => 'Privacy Policy', 'key' => 'legal_privacy_content'],
        'terms' => ['title' => 'Terms & Conditions', 'key' => 'legal_terms_content'],
        'cookies' => ['title' => 'Cookie Policy', 'key' => 'legal_cookies_content'],
    ];

    public static function exists(string $slug): bool
    {
        return isset(self::PAGES[$slug]);
    }

    /** Stored text if an admin has saved it, otherwise the starter text. */
    public static function content(string $slug): string
    {
        return (string) Setting::get(self::PAGES[$slug]['key'], self::defaults($slug));
    }

    /** True when an admin has saved this page at least once. */
    public static function isReviewed(string $slug): bool
    {
        return Setting::query()->where('key', self::PAGES[$slug]['key'])->exists();
    }

    public static function updatedAt(string $slug): \Carbon\CarbonInterface
    {
        $at = Setting::query()->where('key', self::PAGES[$slug]['key'])->value('updated_at');

        return $at ? \Illuminate\Support\Carbon::parse($at) : now();
    }

    public static function render(string $slug): string
    {
        $text = strtr(self::content($slug), [
            '{{company}}' => (string) Setting::get('company_name', 'EdyTech'),
            '{{contact_details}}' => self::contactDetails(),
            '{{optional_cookies}}' => Consent::analyticsId()
                ? 'This website uses **Google Analytics** (a service of Google) to count visits and see which pages are used. It sets cookies beginning `_ga`, which expire after up to two years, and sends usage data to Google. It is **off unless you accept it**, and your IP address is anonymised.'
                : 'Analytics and marketing cookies are **off unless you accept them**. At the moment this website does not run any analytics or marketing tools. If that changes, we will update this page and ask for your consent first.',
            '{{updated}}' => self::updatedAt($slug)->format('j F Y'),
        ]);

        return (string) Str::markdown($text, [
            'html_input' => 'escape',
            'allow_unsafe_links' => false,
            'renderer' => ['soft_break' => "<br />\n"],
        ]);
    }

    private static function contactDetails(): string
    {
        $lines = [];
        if ($email = Setting::get('email')) {
            $lines[] = 'Email: '.$email;
        }
        if ($phone = Setting::get('phone')) {
            $lines[] = 'Phone: '.$phone;
        }
        if ($address = Setting::get('address')) {
            $lines[] = 'Address: '.preg_replace('/\s*\R\s*/', ', ', trim((string) $address));
        }

        return $lines
            ? implode("  \n", $lines)
            : 'Please use the contact form on this website.';
    }

    public static function defaults(string $slug): string
    {
        return match ($slug) {
            'privacy' => <<<'MD'
*Last updated: {{updated}}*

{{company}} ("we", "us") respects your privacy. This policy explains what personal information we collect through this website, why we collect it and the choices you have.

## Information we collect

We collect only what you choose to submit through our forms:

- **Repair bookings:** your name, phone number, email address (optional), device brand and model, a description of the problem, your preferred contact method and preferred date.
- **Contact messages:** your name, email address, phone number (optional), subject and message.
- **Training applications:** your name, email address, phone number, location, experience level, availability and your reasons for applying.

When you use the website, our servers also record basic technical information such as your IP address and browser type to keep the site secure and working.

## How we use it

- To respond to your enquiry, confirm and carry out a repair, or review your training application.
- To contact you about your booking or application, using the method you asked for.
- To keep records of our work, protect the website against abuse and meet legal obligations.

We do not sell your personal information.

## Who we share it with

Only with service providers that help us run the website and send email, and only where needed to provide the service you asked for, or where the law requires it.

## How long we keep it

We keep information for as long as it is needed for the purposes above, including repair records and warranty follow-up, and then delete or anonymise it.

## Cookies

This website uses essential cookies and, only with your consent, optional ones. See our Cookie Policy for details.

## Your rights

You can ask us to tell you what personal information we hold about you, to correct it, or to delete it where we are not required to keep it. You can also withdraw consent for optional cookies at any time.

## Contact us

{{contact_details}}
MD,
            'terms' => <<<'MD'
*Last updated: {{updated}}*

By using the {{company}} website you agree to these terms. If you do not agree, please do not use the site.

## Website information

We try to keep information on this website accurate, but service descriptions, availability, prices and turnaround times can change. Please confirm important details with us before you decide.

## Bookings and enquiries

Submitting a booking or enquiry is a request, not a confirmation. A repair appointment, price or service is only agreed once our team has confirmed it with you.

## Repairs

Diagnosis, quotes, parts, warranty and payment terms are confirmed with you before work begins. Please back up your data before handing over a device; we are not responsible for data loss unless we have agreed otherwise in writing.

## Training

Training applications are subject to review. Programme dates, fees and availability are confirmed to applicants directly.

## Using the website

Please do not misuse the website, attempt unauthorised access, disrupt it, or copy its content for commercial use without our permission.

## Changes

We may update these terms from time to time. The date at the top shows when they were last changed.

## Contact us

{{contact_details}}
MD,
            'cookies' => <<<'MD'
*Last updated: {{updated}}*

Cookies are small files stored on your device. This page explains how {{company}} uses them.

## Essential cookies

These are needed for the website to work and cannot be switched off:

- **Session and security cookies** keep forms working and protect them against forgery and abuse.
- **Your cookie choice** (`edytech_cookie_consent`) remembers what you selected so we do not ask on every visit.

## Optional cookies

{{optional_cookies}}

## Managing your choice

If optional cookies are in use, you can change your mind at any time using **Cookie Preferences** in the footer of any page. You can also delete cookies in your browser settings, which will reset your choice.

## Contact us

{{contact_details}}
MD,
            default => '',
        };
    }
}
