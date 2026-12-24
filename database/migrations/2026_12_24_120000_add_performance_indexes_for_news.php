<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('section_news', function (Blueprint $table) {
            $table->index(['section_id', 'is_published', 'is_pinned', 'published_at'], 'section_news_section_list_idx');
            $table->index(['is_published', 'published_at'], 'section_news_feed_idx');
        });

        Schema::table('village_news', function (Blueprint $table) {
            $table->index(['village_id', 'is_published', 'is_pinned', 'published_at'], 'village_news_village_list_idx');
            $table->index(['is_published', 'published_at'], 'village_news_feed_idx');
        });

        Schema::table('villages', function (Blueprint $table) {
            $table->index(['section_id', 'is_active'], 'villages_section_active_idx');
            $table->index(['is_active', 'id'], 'villages_active_idx');
        });
    }

    public function down(): void
    {
        Schema::table('section_news', function (Blueprint $table) {
            $table->dropIndex('section_news_section_list_idx');
            $table->dropIndex('section_news_feed_idx');
        });

        Schema::table('village_news', function (Blueprint $table) {
            $table->dropIndex('village_news_village_list_idx');
            $table->dropIndex('village_news_feed_idx');
        });

        Schema::table('villages', function (Blueprint $table) {
            $table->dropIndex('villages_section_active_idx');
            $table->dropIndex('villages_active_idx');
        });
    }
};
