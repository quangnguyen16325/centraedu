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
            if (!Schema::hasColumn(CenterQuestionBankConstants::TABLE, 'access_scope')) {
                $table->string('access_scope', 20)
                    ->default('public')
                    ->after('is_public');
            }

            if (!Schema::hasColumn(CenterQuestionBankConstants::TABLE, 'media_file')) {
                $table->text('media_file')
                    ->nullable()
                    ->after('access_scope');
            }

            if (!Schema::hasColumn(CenterQuestionBankConstants::TABLE, 'file_dinh_kem')) {
                $table->text('file_dinh_kem')
                    ->nullable()
                    ->after('media_file');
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

            if (Schema::hasColumn(CenterQuestionBankConstants::TABLE, 'file_dinh_kem')) {
                $columns[] = 'file_dinh_kem';
            }

            if (Schema::hasColumn(CenterQuestionBankConstants::TABLE, 'media_file')) {
                $columns[] = 'media_file';
            }

            if (Schema::hasColumn(CenterQuestionBankConstants::TABLE, 'access_scope')) {
                $columns[] = 'access_scope';
            }

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
