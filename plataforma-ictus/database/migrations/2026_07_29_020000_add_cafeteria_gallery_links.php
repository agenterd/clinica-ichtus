<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('cafeteria_gallery')) {
            Schema::table('cafeteria_gallery', function (Blueprint $table) {
                if (! Schema::hasColumn('cafeteria_gallery', 'link_url')) {
                    $table->string('link_url', 255)->nullable()->after('caption');
                }
                if (! Schema::hasColumn('cafeteria_gallery', 'is_reel')) {
                    $table->boolean('is_reel')->default(false)->after('link_url');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('cafeteria_gallery')) {
            Schema::table('cafeteria_gallery', function (Blueprint $table) {
                if (Schema::hasColumn('cafeteria_gallery', 'link_url')) {
                    $table->dropColumn('link_url');
                }
                if (Schema::hasColumn('cafeteria_gallery', 'is_reel')) {
                    $table->dropColumn('is_reel');
                }
            });
        }
    }
};
