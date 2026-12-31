<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\DB;
use App\Models\Homepage;

final class SchemaService
{
    private string $base;

    public function __construct()
    {
        $this->base = rtrim((string)config('base_url'), '/');
    }

    private function person(array $profile): array
    {
        $socials = Homepage::get()['social'] ?? json_decode((string)$profile['socials'], true) ?: [];
        return [
            '@type' => 'Person',
            '@id' => $this->base . '/#person',
            'name' => $profile['name'],
            'jobTitle' => $profile['title'],
            'url' => $this->base . '/about',
            'image' => $this->base . '/assets/img/samson-portrait.svg',
            'email' => 'mailto:' . $profile['email'],
            'address' => ['@type' => 'PostalAddress', 'addressCountry' => 'KE', 'addressLocality' => 'Kenya'],
            'sameAs' => array_values(array_filter($socials)),
            'knowsAbout' => ['Cloud Architecture', 'AWS', 'Azure', 'Kubernetes', 'Terraform', 'CI/CD', 'Automation', 'n8n', 'Python', 'Cybersecurity', 'ICT Consulting'],
            'worksFor' => ['@id' => $this->base . '/#organization'],
        ];
    }

    public function homeGraph(?array $profile = null, ?array $services = null, ?array $faqs = null): array
    {
        $profile ??= DB::select('SELECT * FROM profiles WHERE id=1') ?? [];
        $services ??= DB::all('SELECT slug,title,summary,deliverables FROM services WHERE is_published=1 ORDER BY sort_order');
        $faqs ??= DB::all('SELECT question,answer FROM faqs WHERE is_published=1 ORDER BY sort_order');
        $homepage = Homepage::get();
        $brand = $homepage['brand'];
        $hero = $homepage['hero'];
        $offers = [];
        foreach ($services as $service) {
            $offers[] = [
                '@type' => 'Offer',
                'itemOffered' => ['@id' => $this->base . '/#service-' . $service['slug']],
            ];
        }
        $graph = [
            $this->person($profile),
            [
                '@type' => 'ProfessionalService',
                '@id' => $this->base . '/#organization',
                'name' => $brand['name'],
                'description' => $hero['subheading'],
                'url' => $this->base . '/',
                'logo' => $this->base . ($brand['logo'] ?? '/assets/img/brand-logo.png'),
                'founder' => ['@id' => $this->base . '/#person'],
                'areaServed' => [['@type' => 'Country', 'name' => 'Kenya'], ['@type' => 'Place', 'name' => 'Worldwide']],
                'priceRange' => 'Contact for a project quote',
                'contactPoint' => ['@type' => 'ContactPoint', 'contactType' => 'sales', 'email' => $profile['email'] ?? config('profile.email'), 'availableLanguage' => ['English', 'Swahili']],
                'hasOfferCatalog' => ['@type' => 'OfferCatalog', 'name' => 'Cloud, Automation & ICT Services', 'itemListElement' => $offers],
            ],
            [
                '@type' => 'WebSite',
                '@id' => $this->base . '/#website',
                'name' => $brand['name'],
                'url' => $this->base . '/',
                'publisher' => ['@id' => $this->base . '/#organization'],
                'potentialAction' => ['@type' => 'SearchAction', 'target' => ['@type' => 'EntryPoint', 'urlTemplate' => $this->base . '/search?q={search_term_string}'], 'query-input' => 'required name=search_term_string'],
            ],
            [
                '@type' => 'WebPage',
                '@id' => $this->base . '/#webpage',
                'url' => $this->base . '/',
                'name' => Homepage::heroHeading($homepage),
                'isPartOf' => ['@id' => $this->base . '/#website'],
                'about' => ['@id' => $this->base . '/#person'],
            ],
            [
                '@type' => 'FAQPage',
                '@id' => $this->base . '/#faq',
                'mainEntity' => array_map(static fn(array $faq): array => [
                    '@type' => 'Question',
                    'name' => $faq['question'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['answer']],
                ], $faqs),
            ],
        ];
        foreach ($services as $service) {
            $graph[] = [
                '@type' => 'Service',
                '@id' => $this->base . '/#service-' . $service['slug'],
                'name' => $service['title'],
                'description' => $service['summary'],
                'url' => $this->base . '/services/' . $service['slug'],
                'provider' => ['@id' => $this->base . '/#organization'],
                'areaServed' => 'Worldwide',
            ];
        }
        return ['@context' => 'https://schema.org', '@graph' => $graph];
    }

    public function pageGraph(string $type, array $data): array
    {
        $base = $this->base;
        $graph = [[
            '@type' => 'WebPage',
            '@id' => $base . '/' . ltrim((string)$data['path'], '/') . '#webpage',
            'url' => $base . $data['path'],
            'name' => $data['title'],
            'isPartOf' => ['@id' => $base . '/#website'],
        ]];
        $graph[] = [
            '@type' => 'BreadcrumbList',
            '@id' => $base . $data['path'] . '#breadcrumb',
            'itemListElement' => $data['breadcrumbs'] ?? [],
        ];
        if ($type === 'Service') {
            $graph[] = [
                '@type' => 'Service',
                '@id' => $base . '/#service-' . $data['slug'],
                'name' => $data['title'],
                'description' => $data['description'],
                'url' => $base . $data['path'],
                'provider' => ['@id' => $base . '/#organization'],
            ];
        } elseif ($type === 'CreativeWork') {
            $graph[] = [
                '@type' => 'CreativeWork',
                '@id' => $base . $data['path'] . '#work',
                'name' => $data['title'],
                'description' => $data['description'],
                'url' => $base . $data['path'],
                'image' => $base . ($data['image'] ?? '/assets/img/og-default.svg'),
                'datePublished' => $data['date'] ?? null,
                'author' => ['@id' => $base . '/#person'],
                'keywords' => $data['keywords'] ?? [],
            ];
        } elseif ($type === 'BlogPosting') {
            $graph[] = [
                '@type' => 'BlogPosting',
                '@id' => $base . $data['path'] . '#post',
                'headline' => $data['title'],
                'description' => $data['description'],
                'image' => $base . ($data['image'] ?? '/assets/img/og-default.svg'),
                'datePublished' => $data['date'],
                'dateModified' => $data['modified'],
                'author' => ['@id' => $base . '/#person'],
                'publisher' => ['@id' => $base . '/#organization'],
                'mainEntityOfPage' => ['@id' => $base . $data['path'] . '#webpage'],
            ];
        }
        return ['@context' => 'https://schema.org', '@graph' => $graph];
    }

    public static function script(array $graph): string
    {
        return '<script type="application/ld+json">' . json_encode($graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) . '</script>';
    }
}
