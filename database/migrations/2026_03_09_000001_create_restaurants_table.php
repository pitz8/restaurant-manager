<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('restaurants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('theme')->default('modern');
            $table->string('google_maps_link')->nullable();
            // Branding
            $table->string('logo')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('primary_color')->default('#4f46e5'); // Indigo 600
            $table->string('font_family')->default('sans');
            // SEO
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            // Socials
            $table->string('instagram_url')->nullable();
            $table->string('facebook_url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('restaurants');
    }
};
