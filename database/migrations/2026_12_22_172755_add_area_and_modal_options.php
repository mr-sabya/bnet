<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quotes', function (Blueprint $table) {
            $table->unsignedBigInteger('district_id')->nullable()->after('address');
            $table->unsignedBigInteger('city_id')->nullable()->after('district_id');
        });

        Schema::table('settings', function (Blueprint $table) {
            $table->boolean('show_quote_modal')->default(true);
        });

        // replace leftover template copy on the About page
        DB::table('about_pages')->where('about_text', 'like', '%T-Mobile%')->update([
            'about_text' => "Fast and reliable broadband for your home and business, with BDIX FTP and movie servers, 24/7 support and simple bKash payment. Tell us your area and we will get you connected.",
        ]);
    }

    public function down(): void
    {
        Schema::table('quotes', function (Blueprint $table) {
            $table->dropColumn(['district_id', 'city_id']);
        });
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn('show_quote_modal');
        });
    }
};
