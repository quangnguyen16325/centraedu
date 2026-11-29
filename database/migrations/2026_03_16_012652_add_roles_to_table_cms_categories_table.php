<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('cms_categories') && !Schema::hasTable('table_cms_categories')) {
            Schema::rename('cms_categories', 'table_cms_categories');
        }
        
        if (Schema::hasTable('cms') && !Schema::hasTable('table_cms')) {
            Schema::rename('cms', 'table_cms');
        }

        Schema::table('table_cms_categories', function (Blueprint $table) {
            if (!Schema::hasColumn('table_cms_categories', 'allowed_roles')) {
                $table->json('allowed_roles')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('table_cms_categories', function (Blueprint $table) {
            if (Schema::hasColumn('table_cms_categories', 'allowed_roles')) {
                $table->dropColumn('allowed_roles');
            }
        });

        if (Schema::hasTable('table_cms_categories') && !Schema::hasTable('cms_categories')) {
            Schema::rename('table_cms_categories', 'cms_categories');
        }
        
        if (Schema::hasTable('table_cms') && !Schema::hasTable('cms')) {
            Schema::rename('table_cms', 'cms');
        }
    }
};
