<?php

namespace Tests\Feature;

use Tests\TestCase;

class SeoTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('app.url', 'https://plafondi.com');
    }

    /**
     * @return array<string, mixed>
     */
    private function schema(): array
    {
        preg_match('#<script type="application/ld\+json">(.+?)</script>#s', $this->get('/')->getContent(), $match);

        return json_decode($match[1], true, flags: JSON_THROW_ON_ERROR);
    }

    public function test_the_page_tells_google_what_it_is_about(): void
    {
        $response = $this->get('/');

        $response->assertSee('<title>გასაჭიმი ჭერები თბილისში: ფასები და მონტაჟი | Plafondi</title>', false);
        $response->assertSee('<meta name="description" content="გასაჭიმი ჭერის მონტაჟი', false);
        $response->assertSee('25 ₾-დან მ²-ზე', false);
        $response->assertSee('<link rel="canonical" href="https://plafondi.com/">', false);
        $response->assertSee('<meta property="og:image" content="'.asset('images/og-image.jpg').'?v=', false);
    }

    public function test_icon_links_change_when_the_icon_changes(): void
    {
        $version = substr(md5_file(public_path('favicon.ico')), 0, 8);

        $this->get('/')->assertSee('<link rel="icon" href="'.asset('favicon.ico').'?v='.$version.'" sizes="48x48">', false);
    }

    public function test_the_main_heading_names_the_product(): void
    {
        preg_match('#<h1>(.+?)</h1>#s', $this->get('/')->getContent(), $match);

        $this->assertStringContainsString('გასაჭიმი ჭერები', strip_tags($match[1]));
    }

    public function test_the_business_details_list_the_area_and_prices(): void
    {
        $business = collect($this->schema()['@graph'])->firstWhere('@type', 'HomeAndConstructionBusiness');

        $this->assertSame('Plafondi', $business['name']);
        $this->assertSame(['თბილისი', 'მცხეთა', 'რუსთავი'], array_column($business['areaServed'], 'name'));
        $this->assertSame([25, 30, 35, 40, 30], array_column(array_column($business['hasOfferCatalog']['itemListElement'], 'priceSpecification'), 'price'));
    }

    public function test_placeholder_contacts_are_not_given_to_google(): void
    {
        config()->set('homepage.contact.placeholder', true);
        $business = collect($this->schema()['@graph'])->firstWhere('@type', 'HomeAndConstructionBusiness');
        $this->assertArrayNotHasKey('telephone', $business);

        config()->set('homepage.contact.placeholder', false);
        config()->set('homepage.contact.phone', '+995 599 12 34 56');
        $business = collect($this->schema()['@graph'])->firstWhere('@type', 'HomeAndConstructionBusiness');
        $this->assertSame('+995599123456', $business['telephone']);
    }

    public function test_the_real_contacts_are_on_the_page_and_given_to_google(): void
    {
        $response = $this->get('/');

        $response->assertSee('href="tel:+995593984734"', false);
        $response->assertSee('href="mailto:info@plafondi.com"', false);
        $response->assertDontSee(config('homepage.contact.demo_note'), false);

        $business = collect($this->schema()['@graph'])->firstWhere('@type', 'HomeAndConstructionBusiness');
        $this->assertSame('+995593984734', $business['telephone']);
        $this->assertSame('info@plafondi.com', $business['email']);
    }

    public function test_the_website_and_the_google_business_profile_point_to_each_other(): void
    {
        $profile = 'https://www.google.com/maps?cid=16460855776110059410';

        foreach (['/' => 'Plafondi Google-ზე', '/ru' => 'Plafondi в Google', '/en' => 'Plafondi on Google'] as $url => $text) {
            $this->get($url)
                ->assertSee('href="'.e($profile).'" target="_blank" rel="noopener"', false)
                ->assertSee($text);
        }

        $business = collect($this->schema()['@graph'])->firstWhere('@type', 'HomeAndConstructionBusiness');
        $this->assertSame($profile, $business['hasMap']);
        $this->assertSame([$profile], $business['sameAs']);

        config()->set('homepage.contact.google_profile', null);
        $this->get('/')->assertDontSee('Plafondi Google-ზე');
    }

    public function test_the_page_has_no_faq_and_google_is_not_told_about_one(): void
    {
        $response = $this->get('/');

        // Google only accepts FAQ markup for questions that are visible on the page.
        $response->assertDontSee('id="faq"', false);
        $this->assertNull(collect($this->schema()['@graph'])->firstWhere('@type', 'FAQPage'));
    }

    public function test_the_faq_answers_in_llms_txt_quote_current_prices(): void
    {
        config()->set('homepage.pricing.finishes.matte.price', 19);

        $this->get('/llms.txt')->assertSee("მქრქალი ჭერის კვადრატული მეტრი 19\u{00A0}₾ ღირს", false);

        foreach (\App\Support\Faq::items(config('homepage')) as $item) {
            $this->assertDoesNotMatchRegularExpression('/\{[a-z_.]+\}/', $item['answer'], 'Unknown price in: '.$item['question']);
        }
    }

    public function test_llms_txt_summarises_the_business_for_ai_assistants(): void
    {
        $response = $this->get('/llms.txt');

        $response->assertOk();
        $response->assertSee('# Plafondi', false);
        $response->assertSee('- მქრქალი: 25 ₾ / მ²', false);
        $response->assertSee('#### რა ღირს გასაჭიმი ჭერი?', false);
        $response->assertDontSee('+995 555 00 00 00', false);
    }

    public function test_the_search_console_verification_file_stays_in_place(): void
    {
        // Google re-checks this file: removing it un-verifies plafondi.com in Search Console.
        $this->assertSame(
            'google-site-verification: google89f41ca1e2fe0815.html',
            trim(file_get_contents(public_path('google89f41ca1e2fe0815.html'))),
        );
    }

    public function test_robots_txt_points_to_the_sitemap(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Sitemap: https://plafondi.com/sitemap.xml', false);
    }

    public function test_the_sitemap_lists_the_page_and_every_project_photo(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

        $xml = simplexml_load_string($response->getContent());
        $this->assertSame('https://plafondi.com/', (string) $xml->url->loc);
        $this->assertCount(count(config('homepage.photos')), $xml->url->children('image', true));
    }

    public function test_the_icons_and_preview_image_exist(): void
    {
        foreach (['favicon.ico', 'favicon.svg', 'apple-touch-icon.png', 'images/logo.png', 'images/og-image.jpg'] as $file) {
            $this->assertFileExists(public_path($file));
            $this->assertGreaterThan(0, filesize(public_path($file)), $file);
        }

        $this->assertSame([1200, 630], array_slice(getimagesize(public_path('images/og-image.jpg')), 0, 2));
    }
}
