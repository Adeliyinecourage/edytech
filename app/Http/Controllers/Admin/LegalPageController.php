<?php

namespace App\\Http\\Controllers\\Admin;

use App\\Http\\Controllers\\Controller;
use App\\Models\\Setting;
use App\\Support\\Activity;
use Illuminate\\Http\\Request;

class LegalPageController extends Controller
{
    private const PAGES = [
        'privacy' => ['title' => 'Privacy Policy', 'key' => 'legal_privacy_content'],
        'terms' => ['title' => 'Terms & Conditions', 'key' => 'legal_terms_content'],
        'cookies' => ['title' => 'Cookie Policy', 'key' => 'legal_cookies_content'],
    ];

    public function index()
    {
        $pages = [];
        foreach (self::PAGES as $slug => $page) {
            $pages[$slug] = [
                ...$page,
                'content' => Setting::get($page['key'], $this->defaultContent($slug)),
                'updated_at' => Setting::query()->where('key', $page['key'])->value('updated_at'),
            ];
        }

        return view('admin.legal-pages.index', compact('pages'));
    }

    public function edit(string $page)
    {
        abort_unless(isset(self::PAGES[$page]), 404);
        $definition = self::PAGES[$page];

        return view('admin.legal-pages.edit', [
            'slug' => $page,
            'page' => $definition,
            'content' => Setting::get($definition['key'], $this->defaultContent($page)),
        ]);
    }

    public function update(Request $request, string $page)
    {
        abort_unless(isset(self::PAGES[$page]), 404);
        $validated = $request->validate([
            'content' => ['required', 'string', 'min:50', 'max:50000'],
        ]);
        $key = self::PAGES[$page]['key'];
        Setting::put($key, trim($validated['content']), 'legal');
        Activity::log('legal_page.updated', null, ['page' => $page]);

        return redirect()->route('admin.legal-pages.index')->with('status', self::PAGES[$page]['title'].' saved.');
    }

    private function defaultContent(string $page): string
    {
        return match ($page) {
            'privacy' => "Last updated: [Add date]\n\nEdyTech respects your privacy. This policy explains the personal information we may collect when you visit our website, contact us, request a repair or apply for training.\n\nInformation we may collect\nWe may collect details you choose to provide, such as your name, phone number, email address, device and repair information, messages and training application details. Basic technical information may also be collected to operate and secure the website.\n\nHow we use information\nWe use information to respond to enquiries, manage bookings and training applications, provide requested services, communicate updates, maintain security and meet legal obligations.\n\nSharing and storage\nWe do not sell personal information. Information may be shared with service providers who help us operate the website or deliver requested services, or where required by law. We take reasonable steps to protect information and retain it only as needed for the purposes described.\n\nYour choices\nYou may contact us to request access to or correction of personal information, or to ask a question about how it is handled. Use the contact details published on this website.\n\nThis is starter website copy. EdyTech should tailor it to its actual data practices and obtain legal review before publication.",
            'terms' => "Last updated: [Add date]\n\nBy using the EdyTech website, you agree to these terms. If you do not agree, please do not use the website.\n\nWebsite information\nWe aim to keep information accurate and current, but service descriptions, availability, prices and turnaround estimates may change. Please confirm important details with our team before making a decision.\n\nBookings and enquiries\nSubmitting a booking or enquiry is a request, not confirmation that a repair appointment, price, part or service has been accepted. Our team will contact you to confirm the next steps.\n\nRepairs and devices\nRepair work, diagnostics, parts availability, warranty coverage, data handling and payment terms should be confirmed in writing for each job before work begins. Customers should back up important data where possible.\n\nTraining\nTraining applications are subject to review and confirmation by EdyTech. Programme dates, availability and other arrangements will be communicated to applicants.\n\nWebsite use and intellectual property\nDo not misuse the website, attempt unauthorised access, disrupt its operation or copy website content for commercial use without permission.\n\nThese terms are starter copy and must be adapted to EdyTech's actual repair, warranty, payment and training policies and reviewed by a qualified legal professional.",
            'cookies' => "Last updated: [Add date]\n\nThis website uses essential technologies to make pages work, protect forms and remember your cookie choices. These are necessary for the website to operate.\n\nOptional cookies\nIf EdyTech adds analytics or marketing tools, those technologies should only be activated after you give consent through the cookie preferences panel. At present, optional categories remain disabled unless enabled by the visitor and supported by an installed service.\n\nManaging your choice\nUse the cookie notice to accept all optional categories, reject non-essential categories or customise your preferences. You can reopen Cookie Preferences using the link in the website footer. Your choice is stored in this browser and can be changed later. Clearing browser storage may reset your choice.\n\nCookies and similar technologies may be set by third-party services when those services are enabled. This policy should be updated to identify the actual providers, purposes and retention periods before any such tools are activated.",
            default => '',
        };
    }
}
