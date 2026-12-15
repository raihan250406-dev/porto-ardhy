<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('display_name');
            $table->string('tagline');
            $table->string('university');
            $table->string('community_name');
            $table->text('bio');
            $table->text('vision_quote');
            $table->string('hero_photo')->default('images/profile/ardhy-hero.jpg');
            $table->string('whatsapp_number');
            $table->string('instagram_url')->nullable();
            $table->json('pillars')->nullable();
            $table->json('roadmap_2028')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};