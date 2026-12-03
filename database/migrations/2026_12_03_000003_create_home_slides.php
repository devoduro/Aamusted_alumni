<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('home_slides', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('subtitle', 300)->nullable();
            $t->string('image_path')->nullable();
            $t->string('link_label', 40)->nullable();
            $t->string('link_url', 500)->nullable();
            $t->unsignedSmallInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_slides');
    }
};
