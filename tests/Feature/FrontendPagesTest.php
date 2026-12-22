<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Service;
use Database\Seeders\AboutListSeeder;
use Database\Seeders\AboutPageSeeder;
use Database\Seeders\FaqSeeder;
use Database\Seeders\HomePageSeeder;
use Database\Seeders\PackageSeeder;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontendPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([SettingSeeder::class, HomePageSeeder::class, AboutPageSeeder::class, AboutListSeeder::class, FaqSeeder::class, PackageSeeder::class]);
    }

    public function test_public_pages_load(): void
    {
        foreach (['/', '/about', '/contact', '/service', '/get-a-quote', '/bkash-payment', '/news'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_home_page_has_seo_tags_and_faq(): void
    {
        $this->get('/')
            ->assertSee('<meta property="og:title"', false)
            ->assertSee('<link rel="canonical"', false)
            ->assertSee('How do I get a new internet connection?');
    }

    public function test_service_details_and_404(): void
    {
        $service = Service::create(['name' => 'Fiber', 'slug' => 'fiber', 'text' => 'Fast fiber', 'icon' => 'x', 'image' => 'a.jpg', 'details' => '<p>Details here</p>']);

        $this->get('/service/fiber')->assertOk()->assertSee('Details here', false);
        $this->get('/service/missing')->assertNotFound();
    }

    public function test_only_published_posts_are_visible(): void
    {
        Post::create(['title' => 'Live', 'slug' => 'live', 'body' => '<p>b</p>', 'is_published' => true, 'published_at' => now()->subDay()]);
        Post::create(['title' => 'Hidden', 'slug' => 'hidden', 'body' => '<p>b</p>', 'is_published' => false]);
        Post::create(['title' => 'Future', 'slug' => 'future', 'body' => '<p>b</p>', 'is_published' => true, 'published_at' => now()->addDay()]);

        $this->get('/news')->assertSee('Live')->assertDontSee('Hidden')->assertDontSee('Future');
        $this->get('/news/live')->assertOk();
        $this->get('/news/hidden')->assertNotFound();
        $this->get('/news/future')->assertNotFound();
    }

    public function test_sitemap_and_robots(): void
    {
        Post::create(['title' => 'Live', 'slug' => 'live', 'body' => '<p>b</p>', 'published_at' => now()->subDay()]);

        $this->get('/sitemap.xml')->assertOk()->assertSee(url('/news/live'), false)->assertSee(url('/about'), false);
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /admin')->assertSee(url('/sitemap.xml'));
    }
}
