<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('settings') && !Schema::hasColumn('settings', 'google_maps_embed')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->text('google_maps_embed')->nullable()->after('postal_code');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('settings') && Schema::hasColumn('settings', 'google_maps_embed')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->dropColumn('google_maps_embed');
            });
        }
    }
};
