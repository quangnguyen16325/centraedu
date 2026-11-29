<?php

use App\Constants\CenterOrderConstants;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable(CenterOrderConstants::TABLE)) {
            return;
        }

        if (!Schema::hasColumn(CenterOrderConstants::TABLE, CenterOrderConstants::COLUMN_ORDER_TYPE)) {
            Schema::table(CenterOrderConstants::TABLE, function (Blueprint $table) {
                $table->string(CenterOrderConstants::COLUMN_ORDER_TYPE, 20)->nullable()->after('is_guest_checkout')->index();
            });
        }

        DB::table(CenterOrderConstants::TABLE)
            ->whereNull(CenterOrderConstants::COLUMN_ORDER_TYPE)
            ->where('is_guest_checkout', 1)
            ->update([CenterOrderConstants::COLUMN_ORDER_TYPE => CenterOrderConstants::TYPE_NEW]);

        $renewalIds = DB::table(CenterOrderConstants::TABLE . ' AS o')
            ->leftJoin('table_center_leads AS l', 'l.id', '=', 'o.lead_id')
            ->whereNull('o.' . CenterOrderConstants::COLUMN_ORDER_TYPE)
            ->where(function ($query) {
                $query->whereNull('o.is_guest_checkout')
                    ->orWhere('o.is_guest_checkout', 0);
            })
            ->whereNotNull('l.converted_to_masv')
            ->where('l.converted_to_masv', '!=', '')
            ->pluck('o.id');

        if ($renewalIds->isNotEmpty()) {
            DB::table(CenterOrderConstants::TABLE)
                ->whereIn('id', $renewalIds)
                ->update([CenterOrderConstants::COLUMN_ORDER_TYPE => CenterOrderConstants::TYPE_RENEWAL]);
        }

        DB::table(CenterOrderConstants::TABLE)
            ->whereNull(CenterOrderConstants::COLUMN_ORDER_TYPE)
            ->update([CenterOrderConstants::COLUMN_ORDER_TYPE => CenterOrderConstants::TYPE_NEW]);
    }

    public function down(): void
    {
        if (!Schema::hasTable(CenterOrderConstants::TABLE) || !Schema::hasColumn(CenterOrderConstants::TABLE, CenterOrderConstants::COLUMN_ORDER_TYPE)) {
            return;
        }

        Schema::table(CenterOrderConstants::TABLE, function (Blueprint $table) {
            $table->dropColumn(CenterOrderConstants::COLUMN_ORDER_TYPE);
        });
    }
};
