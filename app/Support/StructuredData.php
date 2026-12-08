<?php

namespace App\Support;

use App\Models\Service;
use App\Models\Setting;
use Illuminate\Support\Collection;

/**
 * schema.org JSON-LD builders. Everything here describes content that is also
 * visible on the page, as search engines require. Nothing is invented: fields
 * are only included when the owner has actually filled them in.
 */
class StructuredData
{
    /** Business details. LocalBusiness only when a street address exists (search engines require one). */
    public static function organization(): array
    {
        $address = trim((string) preg_replace('/\s+/', ' ', (string) Setting::get('address')));

        $data = [
            '@context' => 'https://schema.org',
            '@type' => $address !== '' ? 'LocalBusiness' : 'Organization',
            'name' => (string) Setting::get('company_name', config('app.name')),
            'url' => url('/'),
        ];

        if ($logo = Setting::get('header_logo')) {
            $data['logo'] = asset('storage/'.$logo);
        }
        if ($phone = Setting::get('phone')) {
            $data['telephone'] = $phone;
        }
        if ($email = Setting::get('email')) {
            $data['email'] = $email;
        }
        if ($address !== '') {
            $data['address'] = ['@type' => 'PostalAddress', 'streetAddress' => $address];
        }

        $sameAs = array_values(array_filter([
            Setting::get('footer_facebook_url'),
            Setting::get('footer_instagram_url'),
            Setting::get('footer_tiktok_url'),
            Setting::get('footer_youtube_url'),
        ]));
        if ($sameAs) {
            $data['sameAs'] = $sameAs;
        }

        return $data;
    }

    public static function service(Service $service): array
    {
        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $service->title,
            'description' => $service->short_description,
            'url' => route('services.show', $service->slug),
            'provider' => [
                '@type' => 'Organization',
                'name' => (string) Setting::get('company_name', config('app.name')),
                'url' => url('/'),
            ],
        ];

        if ($service->relationLoaded('category') && $service->category) {
            $data['serviceType'] = $service->category->name;
        }

        // No "offers" on purpose: the currency is not recorded, and many services are
        // priced after assessment.
        return $data;
    }

    /** @param  array<int, array{0: string, 1: string}>  $items  [name, url] pairs, in order */
    public static function breadcrumbs(array $items): array
    {
        $list = [];
        foreach (array_values($items) as $i => [$name, $url]) {
            $list[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $name, 'item' => $url];
        }

        return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $list];
    }

    /** @param  Collection<int, \App\Models\Faq>  $faqs  published FAQs that are visible on the page */
    public static function faqPage(Collection $faqs): ?array
    {
        if ($faqs->isEmpty()) {
            return null;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faqs->map(fn ($faq) => [
                '@type' => 'Question',
                'name' => $faq->question,
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq->answer],
            ])->values()->all(),
        ];
    }
}
