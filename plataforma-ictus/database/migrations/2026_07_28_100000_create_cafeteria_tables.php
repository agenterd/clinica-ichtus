<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cafeteria_settings', function (Blueprint $table) {
            $table->id();
            $table->string('title', 180)->default('Coffee Break Ichtus');
            $table->text('intro')->nullable();
            $table->string('logo_path', 255)->nullable();
            $table->string('instagram_url', 255)->nullable();
            $table->string('featured_instagram_url', 255)->nullable();
            $table->string('cta_label', 120)->nullable();
            $table->string('cta_url', 255)->nullable();
            $table->string('footer_banner_title', 180)->nullable();
            $table->text('footer_banner_text')->nullable();
            $table->string('footer_banner_button_label', 120)->nullable();
            $table->string('footer_banner_button_url', 255)->nullable();
            $table->boolean('footer_banner_enabled')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('cafeteria_gallery', function (Blueprint $table) {
            $table->id();
            $table->string('image_path', 255);
            $table->string('caption', 255)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cafeteria_gallery');
        Schema::dropIfExists('cafeteria_settings');
    }
};
