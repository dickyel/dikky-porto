<?php

namespace Database\Seeders;

use App\Models\HeroStat;
use App\Models\Service;
use App\Models\SiteProfile;
use App\Models\Testimonial;
use App\Models\Tool;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        SiteProfile::query()->updateOrCreate(
            ['id' => 1],
            [
                'greeting' => "Hello, I'm Dikky",
                'headline' => "Web Developer\n& UI/UX",
                'hire_label' => 'Hire Me',
                'hire_url' => 'mailto:muhammad.dicky7@gmail.com',
                'bio' => 'Fresh graduate and freelancer — Web Developer & UI/UX. Eager to keep learning, contribute in team or solo work, and grow professionally.',
                'photo' => 'src/foto.jpeg',
                'availability' => '(Available for Work)',
                'about_dark_1' => 'Hello, my name is Muhammad Dikky Purwanto,',
                'about_mute_1' => ' a fresh graduate and freelancer focused on web development and UI/UX.',
                'about_dark_2' => ' I have experience working in teams and individually — from Flutter UI slicing to Laravel fullstack apps,',
                'about_mute_2' => ' and I am confident I can contribute positively while continuing to grow.',
                'about_cta_label' => 'See my portfolio',
                'services_heading' => "Services\nI provide",
                'services_subtext' => 'UI/UX design, Flutter frontend, and fullstack web with Laravel — based on real client and internship work.',
                'services_button_label' => 'Hire Me',
                'showcase_heading' => "Selected work\nfrom my portfolio",
                'contact_eyebrow' => 'Have a project in mind?',
                'contact_heading' => "Let's build something\nuseful together.",
                'contact_email' => 'muhammad.dicky7@gmail.com',
            ]
        );

        $tools = [
            ['name' => 'Laravel', 'icon_key' => null, 'sort_order' => 1],
            ['name' => 'MySQL', 'icon_key' => null, 'sort_order' => 2],
            ['name' => 'Flutter', 'icon_key' => null, 'sort_order' => 3],
            ['name' => 'Figma', 'icon_key' => 'figma', 'sort_order' => 4],
            ['name' => 'Adobe XD', 'icon_key' => null, 'sort_order' => 5],
            ['name' => 'UI/UX Design', 'icon_key' => null, 'sort_order' => 6],
            ['name' => 'HTML / CSS / JS', 'icon_key' => null, 'sort_order' => 7],
            ['name' => 'Canva', 'icon_key' => null, 'sort_order' => 8],
        ];

        $toolNames = [];

        foreach ($tools as $tool) {
            $toolNames[] = $tool['name'];

            Tool::query()->updateOrCreate(
                ['name' => $tool['name']],
                $tool + ['is_active' => true]
            );
        }

        Tool::query()->whereNotIn('name', $toolNames)->update(['is_active' => false]);

        $stats = [
            ['value' => '18+', 'label' => 'Portfolio projects', 'sort_order' => 1],
            ['value' => '3+', 'label' => 'Years building', 'sort_order' => 2],
            ['value' => 'UI+Web', 'label' => 'Design & code', 'sort_order' => 3],
        ];

        $statLabels = [];

        foreach ($stats as $stat) {
            $statLabels[] = $stat['label'];

            HeroStat::query()->updateOrCreate(
                ['label' => $stat['label']],
                $stat + ['is_active' => true]
            );
        }

        HeroStat::query()->whereNotIn('label', $statLabels)->update(['is_active' => false]);

        $services = [
            [
                'title' => 'UI/UX Design',
                'description' => 'Mobile and web interface design in Figma / Adobe XD — from onboarding and marketplace flows to travel and streaming app concepts.',
                'thumbnail' => 'media/projects/swa-mobile-ui.jpg',
                'preview_image' => 'media/projects/hubtv-ui.jpg',
                'stats' => [
                    ['value' => '8+', 'label' => 'UI Case Studies'],
                    ['value' => 'Figma', 'label' => 'Primary Tool'],
                    ['value' => 'XD', 'label' => 'Also Used'],
                ],
                'sort_order' => 1,
            ],
            [
                'title' => 'Web Development',
                'description' => 'Fullstack web with Laravel & MySQL — rental e-commerce, leave request systems, brand landing pages, and internal tools.',
                'thumbnail' => 'media/projects/ecommerce-penyewaan.jpg',
                'preview_image' => 'media/projects/wedin-online.jpg',
                'stats' => [
                    ['value' => 'Laravel', 'label' => 'Framework'],
                    ['value' => 'MySQL', 'label' => 'Database'],
                    ['value' => '6+', 'label' => 'Web Projects'],
                ],
                'sort_order' => 2,
            ],
            [
                'title' => 'Flutter Frontend',
                'description' => 'Slicing UI into Flutter and adjusting programs to match designs — internship and personal builds for travel, donations, and rental apps.',
                'thumbnail' => 'media/projects/traveltriple-flutter.jpg',
                'preview_image' => 'media/projects/donations-flutter.jpg',
                'stats' => [
                    ['value' => 'Dart', 'label' => 'Language'],
                    ['value' => '4+', 'label' => 'App Builds'],
                    ['value' => 'UI Slice', 'label' => 'Focus'],
                ],
                'sort_order' => 3,
            ],
        ];

        $serviceTitles = [];

        foreach ($services as $service) {
            $serviceTitles[] = $service['title'];

            Service::query()->updateOrCreate(
                ['title' => $service['title']],
                $service + ['is_active' => true]
            );
        }

        Service::query()->whereNotIn('title', $serviceTitles)->update(['is_active' => false]);

        // CV PDF does not include client testimonials — hide demo quotes.
        Testimonial::query()->update(['is_active' => false]);
    }
}
