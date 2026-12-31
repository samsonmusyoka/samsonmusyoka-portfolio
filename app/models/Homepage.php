<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;
use App\Models\Setting;

final class Homepage
{
    private const SETTING_KEY = 'homepage_content';

    public static function defaults(): array
    {
        return [
            'brand' => [
                'name' => 'Samson Musyoka',
                'role' => 'Cloud · Automation · ICT',
                'logo' => '/assets/img/brand-logo.png',
                'nav_cta_label' => 'Book a consultation',
                'footer_description' => 'Cloud Engineer, Automation Expert & ICT Consultant. Kenya-based. Working worldwide.',
                'email' => 'hello@samsonmusyoka.dev',
                'newsletter_heading' => 'Get practical cloud & automation insights',
                'newsletter_button_label' => 'Subscribe',
                'newsletter_placeholder' => 'Your email address',
                'nav_cta_url' => '/contact',
                'footer_explore_heading' => 'Explore',
                'footer_connect_heading' => 'Connect',
                'footer_social_heading' => 'Elsewhere',
                'footer_case_studies_label' => 'Case studies',
                'footer_faq_label' => 'FAQ',
                'footer_cv_label' => 'Download CV',
                'footer_rss_label' => 'RSS feed',
            ],
            'social' => [
                'linkedin' => 'https://www.linkedin.com/in/samsonmusyoka',
                'github' => 'https://github.com/samsonmusyoka',
                'x' => 'https://x.com/skmusyoka_',
                'youtube' => 'https://www.youtube.com/@samsonmusyoka',
                'credly' => 'https://www.credly.com/users/samsonmusyoka',
            ],
            'navigation' => [
                'services' => 'Services',
                'projects' => 'Projects',
                'about' => 'About',
                'blog' => 'Blog',
                'contact' => 'Contact',
            ],
            'hero' => [
                'availability' => 'Available for select projects',
                'eyebrow' => 'Cloud Engineer · Automation Expert · ICT Consultant',
                'heading_before' => 'I design, automate and secure',
                'heading_highlight' => 'cloud infrastructure',
                'heading_after' => 'that lets teams ship faster.',
                'subheading' => 'Kenya-based and working worldwide. I help ambitious teams build reliable cloud platforms, eliminate repetitive operations and make confident technology decisions.',
                'primary_cta_label' => 'Book a consultation',
                'primary_cta_url' => '/contact',
                'secondary_cta_label' => 'View projects',
                'secondary_cta_url' => '/projects',
                'metrics' => [
                    ['value' => '38', 'suffix' => '%', 'label' => 'Cloud cost reduction'],
                    ['value' => '99.95', 'suffix' => '%', 'label' => 'Platform uptime delivered'],
                    ['value' => '40', 'suffix' => 'k+', 'label' => 'Messages automated monthly'],
                ],
            ],
            'sections' => [
                'trust' => [
                    'enabled' => true, 'order' => 5,
                    'label' => 'Built with trusted platforms',
                    'items' => ['AWS', 'Microsoft Azure', 'Google Cloud', 'Kubernetes', 'Terraform', 'n8n', 'Python', 'GitHub Actions'],
                ],
                'services' => [
                    'enabled' => true, 'order' => 10, 'limit' => 3,
                    'eyebrow' => 'What I do',
                    'title' => "Technical depth.\nBusiness-focused outcomes.",
                    'description' => 'From cloud foundations to everyday workflows, I connect the right systems and make them easier to run.',
                    'button_label' => 'Explore services', 'button_url' => '/services',
                ],
                'projects' => [
                    'enabled' => true, 'order' => 20, 'limit' => 3,
                    'eyebrow' => 'Selected work',
                    'title' => 'Projects with measurable impact.',
                    'description' => '',
                    'button_label' => 'All projects', 'button_url' => '/projects',
                ],
                'metrics' => [
                    'enabled' => true, 'order' => 30,
                    'items' => [
                        ['value' => '38', 'suffix' => '%', 'label' => 'Average cloud run-rate reduction'],
                        ['value' => '14', 'suffix' => 'h', 'label' => 'Saved weekly through automation'],
                        ['value' => '99.95', 'suffix' => '%', 'label' => 'Uptime on Kubernetes migration'],
                        ['value' => '120', 'suffix' => '', 'label' => 'ISO 27001 controls assessed'],
                    ],
                ],
                'testimonials' => [
                    'enabled' => true, 'order' => 40, 'limit' => 3,
                    'eyebrow' => 'Client feedback',
                    'title' => 'Trusted to make complex things clear.',
                    'description' => 'Client feedback is managed in the Testimonials section. No ratings are published as search reviews.',
                ],
                'insights' => [
                    'enabled' => true, 'order' => 50, 'limit' => 3,
                    'eyebrow' => 'Latest insights',
                    'title' => 'Practical ideas for better systems.',
                    'description' => '',
                    'button_label' => 'Read the blog', 'button_url' => '/blog',
                ],
                'faq' => [
                    'enabled' => true, 'order' => 60, 'limit' => 8,
                    'eyebrow' => 'Common questions',
                    'title' => 'Clear answers before we start.',
                    'description' => 'Cloud, automation and consulting explained without the jargon.',
                ],
                'cta' => [
                    'enabled' => true, 'order' => 70,
                    'eyebrow' => 'Have a project in mind?',
                    'title' => 'Let’s build something reliable.',
                    'description' => 'Tell me what you are solving. I’ll respond with a clear next step.',
                    'primary_cta_label' => 'Book a consultation', 'primary_cta_url' => '/contact',
                    'secondary_cta_label' => 'View projects', 'secondary_cta_url' => '/projects',
                ],
            ],
        ];
    }

    public static function get(): array
    {
        $defaults = self::defaults();
        try {
            $saved = json_decode(Setting::get(self::SETTING_KEY, ''), true);
        } catch (\Throwable) {
            $saved = null;
        }
        return is_array($saved) ? array_replace_recursive($defaults, $saved) : $defaults;
    }

    public static function save(array $content): void
    {
        Setting::set(self::SETTING_KEY, json_encode($content, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
    }

    public static function orderedSections(array $content): array
    {
        $sections = $content['sections'] ?? [];
        uasort($sections, static fn(array $a, array $b): int => ((int)($a['order'] ?? 0)) <=> ((int)($b['order'] ?? 0)));
        return $sections;
    }

    public static function heroHeading(array $content): string
    {
        $hero = $content['hero'] ?? [];
        return trim(($hero['heading_before'] ?? '') . ' ' . ($hero['heading_highlight'] ?? '') . ' ' . ($hero['heading_after'] ?? ''));
    }

    public static function syncProfileSocials(array $socials): void
    {
        $filtered = array_filter($socials, static fn(string $value): bool => trim($value) !== '');
        DB::update('profiles', 1, [
            'socials' => json_encode($filtered, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            'updated_by' => (int)($_SESSION['admin_id'] ?? null),
        ]);
    }
}
