<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('group', 40)->index();
            $table->string('key', 120)->unique();
            $table->longText('value')->nullable();
            $table->string('type', 24)->default('string'); // string, text, boolean, integer, float, json
            $table->boolean('is_public')->default(false);
            $table->timestamps();
        });

        Schema::create('theme_presets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('description')->nullable();
            $table->boolean('is_active')->default(false)->index();
            $table->boolean('is_system')->default(true);
            $table->json('tokens');
            $table->longText('custom_css')->nullable();
            $table->timestamps();
        });

        Schema::create('page_sections', function (Blueprint $table) {
            $table->id();
            $table->string('page_key', 80)->default('home')->index();
            $table->string('section_type', 60)->index();
            $table->string('title');
            $table->string('layout_variant', 50)->default('default');
            $table->integer('sort_order')->default(0)->index();
            $table->boolean('is_enabled')->default(true)->index();
            $table->string('status', 20)->default('published')->index(); // published, draft
            $table->json('content');
            $table->json('design');
            $table->json('published_snapshot')->nullable();
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
        });

        Schema::create('section_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('section_type', 60);
            $table->string('layout_variant', 50)->default('default');
            $table->json('content');
            $table->json('design');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('builder_revisions', function (Blueprint $table) {
            $table->id();
            $table->string('page_key', 80)->index();
            $table->string('label');
            $table->json('sections_snapshot');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('builder_revisions');
        Schema::dropIfExists('section_templates');
        Schema::dropIfExists('page_sections');
        Schema::dropIfExists('theme_presets');
        Schema::dropIfExists('settings');
    }
};
