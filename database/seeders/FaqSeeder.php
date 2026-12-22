<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        if (Faq::count() > 0) {
            return;
        }

        foreach ([
            ['How do I get a new internet connection?', 'Submit a connection request from the "Get a Quote" page with your name, phone and address. Our team will call you to confirm coverage and arrange installation.'],
            ['How can I pay my monthly bill?', 'You can pay through bKash. Open the "Bkash Payment" page for the step-by-step instructions.'],
            ['What are the FTP and Movie servers?', 'They are local BDIX servers available to our subscribers, with very fast downloads and streaming. Open the FTP Server and Movie Links menus to browse them.'],
            ['Is there any installation charge?', 'Installation charges depend on your area and package. Our team will tell you the exact amount when they contact you.'],
            ['What should I do if my internet is down?', 'First restart your router. If the problem continues, call our support number shown in the page header or footer.'],
        ] as [$q, $a]) {
            Faq::create(['question' => $q, 'answer' => $a]);
        }
    }
}
