import * as CookieConsent from 'vanilla-cookieconsent';

/**
 * Cookie consent. Only runs when the page supplies window.edyConsent, which the
 * public layout does only when an optional service (Google Analytics) is
 * configured. Google's script is NOT in the page HTML: it is added here, and
 * only after the visitor accepts the "analytics" category.
 */
const config = window.edyConsent;

function loadAnalytics(id) {
    if (window.__edyAnalyticsLoaded) return;
    window.__edyAnalyticsLoaded = true;

    window.dataLayer = window.dataLayer || [];
    window.gtag = function () { window.dataLayer.push(arguments); };
    window.gtag('js', new Date());
    window.gtag('config', id, { anonymize_ip: true });

    const script = document.createElement('script');
    script.async = true;
    script.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(id);
    document.head.appendChild(script);
}

if (config) {
    const esc = (t) => String(t).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const link = (url, text) => `<a href="${url}" class="cc__link">${text}</a>`;

    CookieConsent.run({
        mode: 'opt-in',
        revision: 2,
        cookie: { name: 'edytech_cookie_consent', expiresAfterDays: 180, sameSite: 'Lax', path: '/' },
        guiOptions: {
            consentModal: { layout: 'box wide', position: 'bottom left', equalWeightButtons: false, flipButtons: true },
            preferencesModal: { layout: 'box', position: 'right', equalWeightButtons: false, flipButtons: true },
        },
        categories: {
            necessary: { enabled: true, readOnly: true },
            analytics: {
                autoClear: { cookies: [{ name: /^_ga/ }, { name: '_gid' }] },
                services: {
                    googleAnalytics: {
                        label: 'Google Analytics',
                        onAccept: () => loadAnalytics(config.analyticsId),
                    },
                },
            },
        },
        language: {
            default: 'en',
            translations: {
                en: {
                    consentModal: {
                        title: 'Your privacy matters',
                        description: `${esc(config.company)} uses essential cookies to keep this website secure and working. With your permission, we also use analytics cookies to understand how the site is used. ${link(config.cookiesUrl, 'Read our Cookie Policy')}.`,
                        acceptAllBtn: 'Accept analytics',
                        acceptNecessaryBtn: 'Essential only',
                        showPreferencesBtn: 'Manage preferences',
                        footer: `${link(config.privacyUrl, 'Privacy Policy')} · ${link(config.termsUrl, 'Terms &amp; Conditions')}`,
                    },
                    preferencesModal: {
                        title: 'Cookie preferences',
                        acceptAllBtn: 'Accept analytics',
                        acceptNecessaryBtn: 'Essential only',
                        savePreferencesBtn: 'Save my choices',
                        closeIconLabel: 'Close preferences',
                        serviceCounterLabel: 'Service|Services',
                        sections: [
                            {
                                title: 'How we use cookies',
                                description: 'Cookies are small files stored on your device. Optional cookies stay off unless you turn them on.',
                            },
                            {
                                title: 'Strictly necessary',
                                description: 'Needed for security, forms and remembering this choice. They cannot be switched off.',
                                linkedCategory: 'necessary',
                            },
                            {
                                title: 'Analytics',
                                description: 'Google Analytics helps us see which pages are used so we can improve the site. Only loaded if you accept.',
                                linkedCategory: 'analytics',
                            },
                            {
                                title: 'More information',
                                description: `${link(config.privacyUrl, 'Privacy Policy')} · ${link(config.cookiesUrl, 'Cookie Policy')}`,
                            },
                        ],
                    },
                },
            },
        },
    });
}
