<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->integer('sort_order')->default(0);
            $table->string('title');
            $table->string('role_badge');
            $table->string('organizer');
            $table->string('category');
            $table->string('date_label');
            $table->string('location')->nullable();
            $table->string('credential_number')->nullable();
            $table->string('signatories')->nullable();
            $table->text('description');
            $table->string('image_path')->nullable();
            $table->boolean('is_highlight')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};