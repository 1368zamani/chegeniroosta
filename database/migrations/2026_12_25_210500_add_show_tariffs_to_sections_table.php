<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('sections', 'show_tariffs')) {
            Schema::table('sections', function (Blueprint $table) {
                $table->boolean('show_tariffs')->default(true)->after('is_active');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('sections', 'show_tariffs')) {
            Schema::table('sections', function (Blueprint $table) {
                $table->dropColumn('show_tariffs');
            });
        }
    }
};
