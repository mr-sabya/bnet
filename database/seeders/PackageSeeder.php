<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

/**
 * DEMO packages (placeholder prices) so a fresh install is not empty.
 * Only runs when there are no packages; edit them in Admin > Package.
 */
class PackageSeeder extends Seeder
{
    public function run(): void
    {
        if (Package::count() > 0) {
            return;
        }

        foreach ([[5, 500], [10, 700], [20, 1000]] as [$mbps, $price]) {
            Package::create([
                'name' => "Home {$mbps} Mbps",
                'bandwidth' => $mbps,
                'price' => $price,
                'feature_1' => "{$mbps} Mbps speed",
                'feature_2' => 'BDIX FTP & movie servers',
                'feature_3' => 'Unlimited data',
                'feature_4' => '24/7 support',
                'feature_5' => 'Free installation support',
            ]);
        }
    }
}
