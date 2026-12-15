<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_home_page_renders_every_section(): void
    {
        $response = $this->get('/');

        $response->assertOk();

        foreach (['home', 'projects', 'services', 'calculator', 'area', 'contact', 'map'] as $id) {
            $response->assertSee('id="'.$id.'"', false);
        }

        // The before/after photos and the projects share the projects section.
        $response->assertDontSee('id="results"', false);
    }

    public function test_our_work_comes_right_after_the_hero_and_first_in_the_menu(): void
    {
        $response = $this->get('/');

        $response->assertSeeInOrder(['id="home"', 'id="projects"', 'id="services"'], false);
        $this->assertSame('#projects', config('homepage.nav.items.0.href'));
    }

    public function test_our_work_shows_before_and_after_and_the_projects_without_tabs(): void
    {
        $response = $this->get('/');
        $projects = config('homepage.projects');

        // Everything is on show: nothing hides behind a tab.
        $response->assertSeeInOrder([
            $projects['compare_title'], 'data-compare',
            $projects['gallery_title'], 'data-gallery',
            $projects['cta'],
        ], false);
        $response->assertDontSee('role="tablist"', false);
        $response->assertDontSee('role="tabpanel"', false);

        // The low-quality videos were taken off the page.
        $response->assertDontSee('<video', false);
        $response->assertDontSee('videos/', false);
    }

    public function test_before_and_after_photos_are_shown(): void
    {
        $response = $this->get('/');
        $section = config('homepage.transformation');

        foreach ($section['pairs'] as $pair) {
            $response->assertSeeInOrder([
                'data-compare',
                'images/projects/'.$pair['before'].'.webp',
                'images/projects/'.$pair['after'].'.webp',
                $pair['title'],
            ], false);
        }
    }

    public function test_projects_show_their_titles_and_cover_photos(): void
    {
        $response = $this->get('/');

        foreach (config('homepage.projects.items') as $project) {
            $response->assertSee($project['title']);
            $response->assertSee('images/projects/'.$project['photos'][0].'.webp', false);
        }
    }

    public function test_cards_and_projects_only_use_listed_photos(): void
    {
        $photos = config('homepage.photos');

        foreach (config('homepage.projects.items') as $project) {
            foreach ($project['photos'] as $name) {
                $this->assertArrayHasKey($name, $photos);
            }
        }

        foreach (config('homepage.services.items') as $service) {
            $this->assertArrayHasKey($service['photo'], $photos);
        }
    }

    public function test_every_photo_file_exists_at_its_listed_size(): void
    {
        foreach (config('homepage.photos') as $name => $photo) {
            $path = public_path("images/projects/{$name}.webp");

            $this->assertFileExists($path);
            $this->assertSame([$photo['width'], $photo['height']], array_slice(getimagesize($path), 0, 2), $name);

            if ($photo['width'] > 600) {
                $this->assertSame(600, getimagesize(public_path("images/projects/{$name}-sm.webp"))[0], $name);
            }
        }
    }

    public function test_service_cards_list_their_prices_from_config(): void
    {
        $response = $this->get('/');

        $response->assertSeeInOrder([
            'მქრქალი', '25 ₾', '/ მ²',
            'სატინი', '30 ₾', '/ მ²',
            'პრიალა', '35 ₾', '/ მ²',
            'პრემიუმ ევროპული', '40 ₾', '/ მ²',
            'ჭერის მონტაჟი', '50 ₾', '/ მ²',
            'ერთი ჭერის მინიმუმი', '180 ₾',
            'სანათის წერტილი', '12 ₾', '/ ცალი',
            'მილი ან ვენტილაცია', '10 ₾', '/ ცალი',
            'დამატებითი კუთხე', '4 ₾', '/ ცალი',
            'ჩრდილოვანი პროფილი', '22 ₾', '/ მ',
            'ფარდის ნიშა', '110 ₾', '/ მ',
        ]);
    }

    public function test_calculator_offers_four_finishes_and_no_wall_types(): void
    {
        $response = $this->get('/');

        $response->assertSeeInOrder([
            'value="matte" data-calc-finish', 'მქრქალი', '25 ₾',
            'value="satin" data-calc-finish', 'სატინი', '30 ₾',
            'value="gloss" data-calc-finish', 'პრიალა', '35 ₾',
            'value="premium" data-calc-finish', 'პრემიუმ ევროპული', '40 ₾',
        ], false);
        $response->assertDontSee('data-calc-wall', false);
        $response->assertDontSee('კაფელ');
        $response->assertDontSee('კერამო-გრანიტ');
    }

    public function test_hero_shows_the_cheapest_finish_price(): void
    {
        $this->get('/')->assertSee('25 ₾-დან');
    }

    public function test_hero_shows_only_photos_of_our_own_work(): void
    {
        $photos = config('homepage.photos');
        $response = $this->get('/');

        foreach (config('homepage.hero.slides') as $slide) {
            $this->assertArrayHasKey($slide['photo'], $photos, 'Hero slide is not one of our photos: '.$slide['photo']);
            $response->assertSee('images/projects/'.$slide['photo'].'.webp', false);
        }

        // No stock photos anywhere on the page.
        $response->assertDontSee('pexels', false);
        $response->assertDontSee('unsplash', false);
    }

    public function test_hero_heading_keeps_the_search_words(): void
    {
        $html = $this->get('/')->getContent();

        $this->assertMatchesRegularExpression('~<h1>.*გასაჭიმი ჭერები.*ჭერი, რომელიც სივრცის\s*<span[^>]*>ხასიათს ქმნის</span>.*</h1>~s', $html);
        $this->assertStringContainsString('href="#projects"', $html);
    }

    public function test_page_calls_the_product_gasachimi_cheri(): void
    {
        $response = $this->get('/');

        $response->assertSee('გასაჭიმი ჭერები თბილისში');
        $response->assertDontSee('გაჭიმული');
    }

    public function test_service_cards_carry_calculator_presets(): void
    {
        $response = $this->get('/');

        $response->assertSee('data-calc-preset', false);
        $response->assertSee('data-calculator-config', false);
    }

    public function test_changing_a_price_in_config_updates_the_page(): void
    {
        config()->set('homepage.pricing.finishes.matte.price', 19);

        $response = $this->get('/');

        $response->assertSee('19 ₾-დან');
        $response->assertSeeInOrder(['მქრქალი', '19 ₾', '/ მ²']);
    }
}
