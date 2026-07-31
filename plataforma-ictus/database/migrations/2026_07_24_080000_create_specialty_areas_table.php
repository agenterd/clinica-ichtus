<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('specialty_areas', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 40)->unique();
            $table->string('title', 120);
            $table->text('hub_summary')->nullable();
            $table->text('lead')->nullable();
            $table->string('isotipo_path', 255)->nullable();
            $table->string('page_url', 120)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('specialty_topics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('specialty_area_id')->constrained('specialty_areas')->cascadeOnDelete();
            $table->string('title', 180);
            $table->string('anchor_id', 80);
            $table->text('excerpt')->nullable();
            $table->longText('body_html')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('specialty_topics');
        Schema::dropIfExists('specialty_areas');
    }
};
