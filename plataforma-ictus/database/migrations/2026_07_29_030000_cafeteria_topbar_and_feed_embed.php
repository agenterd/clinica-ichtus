<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cafeteria_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('cafeteria_settings', 'top_bar_kicker')) {
                $table->string('top_bar_kicker', 120)->nullable()->after('intro');
            }
            if (! Schema::hasColumn('cafeteria_settings', 'location_note')) {
                $table->string('location_note', 255)->nullable()->after('top_bar_kicker');
            }
            if (! Schema::hasColumn('cafeteria_settings', 'instagram_feed_embed_html')) {
                $table->mediumText('instagram_feed_embed_html')->nullable()->after('featured_instagram_url');
            }
        });
    }

    public function down(): void
    {
        Schema::table('cafeteria_settings', function (Blueprint $table) {
            $cols = ['top_bar_kicker', 'location_note', 'instagram_feed_embed_html'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('cafeteria_settings', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
