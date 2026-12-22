<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Creates/updates the admin account from ADMIN_EMAIL / ADMIN_PASSWORD (.env).
 * Nothing is created when they are not set, so no default password ever exists.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (!$email || !$password) {
            $this->command?->warn('ADMIN_EMAIL / ADMIN_PASSWORD not set - skipping admin user.');
            return;
        }

        $district = District::first() ?? District::create(['name' => 'Khulna']);
        $city = City::first() ?? City::create(['name' => 'Khulna', 'district_id' => $district->id]);

        $user = User::firstOrNew(['email' => $email]);
        $user->fill([
            'name' => $user->name ?: (env('ADMIN_NAME') ?: 'Administrator'),
            'phone' => $user->phone ?: (env('ADMIN_PHONE') ?: '01000000000'),
            'district_id' => $user->district_id ?: $district->id,
            'city_id' => $user->city_id ?: $city->id,
            'refer_code' => $user->refer_code ?: Str::upper(Str::random(8)),
            'is_admin' => true,
            'password' => $password,
        ])->save();
    }
}
