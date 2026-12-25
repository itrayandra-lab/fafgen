<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Fix sliders table — migration creates is_active/order but model uses status/position/label
        if (Schema::hasTable('sliders')) {
            // Add missing columns if they don't exist
            if (!Schema::hasColumn('sliders', 'status')) {
                Schema::table('sliders', function (Blueprint $table) {
                    $table->enum('status', ['active', 'inactive'])->default('active')->after('id');
                });
            }

            if (!Schema::hasColumn('sliders', 'position')) {
                Schema::table('sliders', function (Blueprint $table) {
                    $table->integer('position')->default(0)->after('status');
                });
            }

            if (!Schema::hasColumn('sliders', 'label')) {
                Schema::table('sliders', function (Blueprint $table) {
                    $table->string('label')->nullable()->after('id');
                });
            }

            if (!Schema::hasColumn('sliders', 'image')) {
                Schema::table('sliders', function (Blueprint $table) {
                    $table->string('image')->nullable()->after('label');
                });
            }

            if (!Schema::hasColumn('sliders', 'subtitle')) {
                Schema::table('sliders', function (Blueprint $table) {
                    $table->string('subtitle')->nullable()->after('image');
                });
            }

            // Migrate data from old columns to new columns if old columns exist
            if (Schema::hasColumn('sliders', 'is_active') && Schema::hasColumn('sliders', 'status')) {
                DB::statement("UPDATE sliders SET status = CASE WHEN is_active = 1 THEN 'active' ELSE 'inactive' END WHERE status IS NULL OR status = ''");
            }

            if (Schema::hasColumn('sliders', 'order') && Schema::hasColumn('sliders', 'position')) {
                DB::statement("UPDATE sliders SET position = `order` WHERE position = 0 OR position IS NULL");
            }

            if (Schema::hasColumn('sliders', 'title') && Schema::hasColumn('sliders', 'label')) {
                DB::statement("UPDATE sliders SET label = title WHERE label IS NULL OR label = ''");
            }

            // Drop old columns if they exist (and new ones are in place)
            Schema::table('sliders', function (Blueprint $table) {
                $columns = Schema::getColumnListing('sliders');
                if (in_array('is_active', $columns)) {
                    $table->dropColumn('is_active');
                }
                if (in_array('order', $columns)) {
                    $table->dropColumn('order');
                }
                if (in_array('button_text', $columns)) {
                    $table->dropColumn('button_text');
                }
                if (in_array('button_url', $columns)) {
                    $table->dropColumn('button_url');
                }
                if (in_array('title', $columns) && in_array('label', $columns)) {
                    $table->dropColumn('title');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('sliders')) {
            Schema::table('sliders', function (Blueprint $table) {
                if (!Schema::hasColumn('sliders', 'is_active')) {
                    $table->boolean('is_active')->default(true);
                }
                if (!Schema::hasColumn('sliders', 'order')) {
                    $table->integer('order')->default(0);
                }
            });
        }
    }
};
