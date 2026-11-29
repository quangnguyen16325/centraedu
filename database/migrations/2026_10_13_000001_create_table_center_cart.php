<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable('table_center_cart')) {
            Schema::create('table_center_cart', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('lead_id');
                $table->unsignedBigInteger('khoa_hoc_id');
                $table->timestamps();

                $table->unique(['lead_id', 'khoa_hoc_id'], 'center_cart_lead_khoa_hoc_unique');
                $table->index('lead_id', 'center_cart_lead_id_idx');
                $table->index('khoa_hoc_id', 'center_cart_khoa_hoc_id_idx');
            });

            return;
        }

        Schema::table('table_center_cart', function (Blueprint $table): void {
            if (!Schema::hasColumn('table_center_cart', 'lead_id')) {
                $table->unsignedBigInteger('lead_id')->after('id');
            }

            if (!Schema::hasColumn('table_center_cart', 'khoa_hoc_id')) {
                $table->unsignedBigInteger('khoa_hoc_id')->after('lead_id');
            }

            if (!Schema::hasColumn('table_center_cart', 'created_at') && !Schema::hasColumn('table_center_cart', 'updated_at')) {
                $table->timestamps();
            }
        });

        if (Schema::hasColumn('table_center_cart', 'lead_id') && Schema::hasColumn('table_center_cart', 'khoa_hoc_id')) {
            if (!Schema::hasIndex('table_center_cart', 'center_cart_lead_khoa_hoc_unique')
                && !Schema::hasIndex('table_center_cart', ['lead_id', 'khoa_hoc_id'])) {
                $duplicateCount = DB::table('table_center_cart')
                    ->select('lead_id', 'khoa_hoc_id', DB::raw('COUNT(*) as total'))
                    ->groupBy('lead_id', 'khoa_hoc_id')
                    ->having('total', '>', 1)
                    ->get()
                    ->count();

                if ($duplicateCount > 0) {
                    throw new RuntimeException(
                        "Cannot add unique constraint on table_center_cart: found {$duplicateCount} duplicate (lead_id, khoa_hoc_id) group(s). " .
                        'Please review and manually resolve duplicate records before applying this migration.'
                    );
                }

                Schema::table('table_center_cart', function (Blueprint $table): void {
                    $table->unique(['lead_id', 'khoa_hoc_id'], 'center_cart_lead_khoa_hoc_unique');
                });
            }

            if (!Schema::hasIndex('table_center_cart', 'center_cart_lead_id_idx')
                && !Schema::hasIndex('table_center_cart', ['lead_id'])) {
                Schema::table('table_center_cart', function (Blueprint $table): void {
                    $table->index('lead_id', 'center_cart_lead_id_idx');
                });
            }

            if (!Schema::hasIndex('table_center_cart', 'center_cart_khoa_hoc_id_idx')
                && !Schema::hasIndex('table_center_cart', ['khoa_hoc_id'])) {
                Schema::table('table_center_cart', function (Blueprint $table): void {
                    $table->index('khoa_hoc_id', 'center_cart_khoa_hoc_id_idx');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('table_center_cart');
    }
};
