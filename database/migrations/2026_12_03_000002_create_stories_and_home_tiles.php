<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('stories', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('excerpt', 500)->nullable();
            $t->longText('body');
            $t->string('image_path')->nullable();
            $t->boolean('is_published')->default(true);
            $t->timestamp('published_at')->nullable()->index();
            $t->timestamps();
        });

        Schema::create('home_tiles', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('url');
            $t->string('image_path')->nullable();
            $t->unsignedSmallInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        $now = now();
        DB::table('home_tiles')->insert([
            ['title' => 'Register as an Alumnus', 'url' => '/alumni/register', 'sort_order' => 1, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Job Opportunities', 'url' => '/jobs', 'sort_order' => 2, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Meet Our Executives', 'url' => '/executives', 'sort_order' => 3, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('home_tiles');
        Schema::dropIfExists('stories');
    }
};
