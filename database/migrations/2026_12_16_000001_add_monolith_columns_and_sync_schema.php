<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddMonolithColumnsAndSyncSchema extends Migration
{
    /**
     * Backward-aware schema sync for unified Laravel monolith.
     * Safely checks for columns before adding or modifying.
     */
    public function up()
    {
        if (Schema::hasTable('leads')) {
            Schema::table('leads', function (Blueprint $table) {
                if (!Schema::hasColumn('leads', 'pin_code')) {
                    $table->string('pin_code', 20)->nullable()->after('country');
                }
                if (!Schema::hasColumn('leads', 'category')) {
                    $table->string('category', 50)->nullable()->after('package_selection');
                }
                if (!Schema::hasColumn('leads', 'combo')) {
                    $table->string('combo', 100)->nullable()->after('category');
                }
                if (!Schema::hasColumn('leads', 'source_page')) {
                    $table->string('source_page', 100)->nullable()->default('Home Page Modal')->after('description_allergies');
                }
            });
        }

        if (Schema::hasTable('testimonials')) {
            Schema::table('testimonials', function (Blueprint $table) {
                if (!Schema::hasColumn('testimonials', 'video_url')) {
                    $table->string('video_url')->nullable()->after('avatar_url');
                }
                if (!Schema::hasColumn('testimonials', 'video_title')) {
                    $table->string('video_title')->nullable()->after('video_url');
                }
                if (!Schema::hasColumn('testimonials', 'is_video')) {
                    $table->boolean('is_video')->default(false)->after('video_title');
                }
            });
        }

        if (Schema::hasTable('delivery_areas') && DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE delivery_areas MODIFY icon VARCHAR(255) DEFAULT '📍'");
        }
    }

    public function down()
    {
        if (Schema::hasTable('leads')) {
            Schema::table('leads', function (Blueprint $table) {
                $cols = array_filter(['pin_code', 'category', 'combo', 'source_page'], fn ($c) => Schema::hasColumn('leads', $c));
                if (!empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
}
