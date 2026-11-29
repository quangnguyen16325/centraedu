<?php

use App\Constants\CenterQuestionBankConstants;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table(CenterQuestionBankConstants::TABLE, function (Blueprint $table) {
            if (!Schema::hasColumn(CenterQuestionBankConstants::TABLE, 'trang_thai')) {
                $table->string('trang_thai', 20)
                    ->default(CenterQuestionBankConstants::STATUS_ACTIVE)
                    ->after('tag');
            }

            if (!Schema::hasColumn(CenterQuestionBankConstants::TABLE, 'is_public')) {
                $table->boolean('is_public')
                    ->default((bool) CenterQuestionBankConstants::ACCESS_PUBLIC)
                    ->after('trang_thai');
            }

            if (!Schema::hasColumn(CenterQuestionBankConstants::TABLE, 'mo_ta')) {
                $table->text('mo_ta')->nullable()->after('is_public');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table(CenterQuestionBankConstants::TABLE, function (Blueprint $table) {
            $columns = [];

            if (Schema::hasColumn(CenterQuestionBankConstants::TABLE, 'mo_ta')) {
                $columns[] = 'mo_ta';
            }

            if (Schema::hasColumn(CenterQuestionBankConstants::TABLE, 'is_public')) {
                $columns[] = 'is_public';
            }

            if (Schema::hasColumn(CenterQuestionBankConstants::TABLE, 'trang_thai')) {
                $columns[] = 'trang_thai';
            }

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
