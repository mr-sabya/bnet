<?php

namespace Tests\Feature\Admin;

use App\Livewire\Backend\Faq\Index as FaqIndex;
use App\Livewire\Backend\Post\Index as PostIndex;
use App\Livewire\Backend\Profile\Index as ProfileIndex;
use App\Livewire\Backend\Quote\Index as QuoteIndex;
use App\Models\City;
use App\Models\District;
use App\Models\Faq;
use App\Models\Package;
use App\Models\Post;
use App\Models\Quote;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\AboutPageSeeder;
use Database\Seeders\PackageSeeder;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([SettingSeeder::class, PackageSeeder::class, AboutPageSeeder::class]);
    }

    private function makeUser(bool $admin): User
    {
        $d = District::firstOrCreate(['name' => 'D']);
        $c = City::firstOrCreate(['name' => 'C', 'district_id' => $d->id]);

        return User::create([
            'name' => 'U', 'email' => ($admin ? 'admin' : 'user') . '@example.com', 'password' => 'secret-pass-1',
            'phone' => $admin ? '01000000001' : '01000000002', 'district_id' => $d->id, 'city_id' => $c->id,
            'refer_code' => $admin ? 'AAAA1111' : 'BBBB2222', 'is_admin' => $admin,
        ]);
    }

    public function test_guests_and_non_admins_are_sent_to_login(): void
    {
        foreach (['/admin', '/admin/quote', '/admin/post', '/admin/faq', '/admin/profile'] as $url) {
            $this->get($url)->assertRedirect(route('admin.login'));
        }

        $this->actingAs($this->makeUser(false))->get('/admin/quote')->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_open_admin_pages(): void
    {
        $this->actingAs($this->makeUser(true));

        foreach (['/admin', '/admin/quote', '/admin/post', '/admin/faq', '/admin/brand', '/admin/about-page', '/admin/about-list', '/admin/profile', '/admin/setting/site'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_quote_status_can_be_changed_and_note_saved(): void
    {
        $this->actingAs($this->makeUser(true));
        $q = Quote::create(['name' => 'X', 'phone' => '01712345678', 'package_id' => Package::first()->id, 'address' => 'a']);

        Livewire::test(QuoteIndex::class)->call('quickStatus', $q->id, 'contacted');
        $this->assertSame('contacted', $q->fresh()->status);

        Livewire::test(QuoteIndex::class)->call('quickStatus', $q->id, 'hacked');
        $this->assertSame('contacted', $q->fresh()->status);

        Livewire::test(QuoteIndex::class)->call('view', $q->id)->set('status', 'connected')->set('note', 'Called')->call('update');
        $this->assertSame(['connected', 'Called'], [$q->fresh()->status, $q->fresh()->note]);
    }

    public function test_faq_crud(): void
    {
        $this->actingAs($this->makeUser(true));

        Livewire::test(FaqIndex::class)->call('store')->assertHasErrors(['question', 'answer']);
        Livewire::test(FaqIndex::class)->set('question', 'Q?')->set('answer', 'A')->call('store');
        $faq = Faq::first();
        $this->assertSame('Q?', $faq->question);

        Livewire::test(FaqIndex::class)->call('getDeleteId', $faq->id)->call('delete');
        $this->assertSame(0, Faq::count());
    }

    public function test_post_create_requires_unique_slug(): void
    {
        $this->actingAs($this->makeUser(true));

        Livewire::test(PostIndex::class)->call('create')->set('title', 'Hello World')->set('body', '<p>x</p>')->call('store')->assertHasNoErrors();
        $this->assertSame('hello-world', Post::first()->slug);

        Livewire::test(PostIndex::class)->call('create')->set('title', 'Hello World')->set('body', '<p>y</p>')->call('store')->assertHasErrors('slug');
    }

    public function test_password_change_requires_current_password(): void
    {
        $user = $this->makeUser(true);
        $this->actingAs($user);

        Livewire::test(ProfileIndex::class)->set('current_password', 'wrong')->set('password', 'new-password-1')->set('password_confirmation', 'new-password-1')
            ->call('updatePassword')->assertHasErrors('current_password');
        $this->assertTrue(Hash::check('secret-pass-1', $user->fresh()->password));

        Livewire::test(ProfileIndex::class)->set('current_password', 'secret-pass-1')->set('password', 'new-password-1')->set('password_confirmation', 'new-password-1')
            ->call('updatePassword')->assertHasNoErrors();
        $this->assertTrue(Hash::check('new-password-1', $user->fresh()->password));
    }

    public function test_setting_cache_is_cleared_on_save(): void
    {
        $this->assertSame('Netfix', Setting::current()->site_title);

        Setting::first()->update(['site_title' => 'BNET']);

        $this->assertSame('BNET', Setting::current()->site_title);
    }
}
