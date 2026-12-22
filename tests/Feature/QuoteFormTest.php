<?php

namespace Tests\Feature;

use App\Livewire\Frontend\Component\QuoteForm;
use App\Models\City;
use App\Models\District;
use App\Models\Package;
use App\Models\Quote;
use Database\Seeders\PackageSeeder;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use Tests\TestCase;

class QuoteFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([SettingSeeder::class, PackageSeeder::class]);
        RateLimiter::clear('quote-request:127.0.0.1');
    }

    private function fill($component, array $over = [])
    {
        $data = array_merge([
            'name' => 'Rahim',
            'phone' => '01712345678',
            'package_id' => Package::first()->id,
            'address' => 'House 1, Road 2',
        ], $over);

        foreach ($data as $k => $v) {
            $component->set($k, $v);
        }

        return $component;
    }

    public function test_valid_request_is_saved_with_new_status(): void
    {
        $this->fill(Livewire::test(QuoteForm::class))->call('store')->assertHasNoErrors();

        $this->assertDatabaseHas('quotes', ['name' => 'Rahim', 'phone' => '01712345678', 'status' => 'new']);
    }

    public function test_phone_with_country_code_and_spaces_is_accepted(): void
    {
        $this->fill(Livewire::test(QuoteForm::class), ['phone' => '+88 017-1234 5678'])->call('store')->assertHasNoErrors();

        $this->assertDatabaseHas('quotes', ['phone' => '+8801712345678']);
    }

    public function test_invalid_phone_is_rejected(): void
    {
        foreach (['12345', '0212345678', 'abcdefghijk'] as $bad) {
            $this->fill(Livewire::test(QuoteForm::class), ['phone' => $bad])->call('store')->assertHasErrors('phone');
        }

        $this->assertSame(0, Quote::count());
    }

    public function test_required_fields(): void
    {
        Livewire::test(QuoteForm::class)->call('store')->assertHasErrors(['name', 'phone', 'package_id', 'address']);
    }

    public function test_honeypot_stores_nothing(): void
    {
        $this->fill(Livewire::test(QuoteForm::class), ['website' => 'http://spam.example'])->call('store');

        $this->assertSame(0, Quote::count());
    }

    public function test_city_must_belong_to_selected_district(): void
    {
        $d1 = District::create(['name' => 'A']);
        $d2 = District::create(['name' => 'B']);
        $c2 = City::create(['name' => 'CityB', 'district_id' => $d2->id]);

        $this->fill(Livewire::test(QuoteForm::class), ['district_id' => $d1->id, 'city_id' => $c2->id])
            ->call('store')->assertHasErrors('city_id');
    }

    public function test_rate_limit_after_five_requests(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->fill(Livewire::test(QuoteForm::class))->call('store')->assertHasNoErrors();
        }

        $this->fill(Livewire::test(QuoteForm::class))->call('store')->assertHasErrors('phone');
        $this->assertSame(5, Quote::count());
    }
}
