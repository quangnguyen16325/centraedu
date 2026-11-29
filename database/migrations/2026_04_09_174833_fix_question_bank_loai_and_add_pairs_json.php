<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if ('sqlite' !== DB::getDriverName()) {
            DB::statement("ALTER TABLE `table_center_question_bank` MODIFY `loai` VARCHAR(30) NOT NULL DEFAULT 'CHON_MOT'");
        }

        Schema::table('table_center_question_bank', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_question_bank', 'options_json')) {
                $table->text('options_json')->nullable()->after('dap_an_d');
            }

            if (!Schema::hasColumn('table_center_question_bank', 'pairs_json')) {
                $table->text('pairs_json')->nullable()->after('options_json');
            }

        });

        $enumMap = [
            'trac_nghiem' => 'CHON_MOT',
            'dung_sai'    => 'CHON_MOT',
            'tu_luan'     => 'TL_DAI',
            'dien_khuyet' => 'TL_NGAN',
        ];

        foreach ($enumMap as $old => $new) {
            DB::table('table_center_question_bank')
                ->where('loai', $old)
                ->update(['loai' => $new]);
        }


        $oldNoi = DB::table('table_center_question_bank')
            ->where('loai', 'NOI')
            ->whereNull('pairs_json')
            ->get();

        foreach ($oldNoi as $q) {
            $pairs = [];
            $fields = [
                $q->dap_an_a ?? null,
                $q->dap_an_b ?? null,
                $q->dap_an_c ?? null,
                $q->dap_an_d ?? null,
            ];

            foreach ($fields as $field) {
                if (empty($field)) continue;

                if (str_contains($field, '->')) {
                    [$left, $right] = array_map('trim', explode('->', $field, 2));
                } else {
                    $left = trim($field);
                    $right = '';
                }
                $pairs[] = [
                    'id'    => \Illuminate\Support\Str::uuid()->toString(),
                    'left'  => $left,
                    'right' => $right,
                ];
            }

            if (!empty($pairs)) {
                DB::table('table_center_question_bank')
                    ->where('id', $q->id)
                    ->update(['pairs_json' => json_encode($pairs, JSON_UNESCAPED_UNICODE)]);
            }
        }
    }

    public function down(): void
    {
        $reverseMap = [
            'CHON_MOT'  => 'trac_nghiem',
            'CHON_NHIEU'=> 'trac_nghiem',
            'TL_DAI'    => 'tu_luan',
            'TL_NGAN'   => 'dien_khuyet',
            'NOI'       => 'trac_nghiem',
        ];

        foreach ($reverseMap as $new => $old) {
            DB::table('table_center_question_bank')
                ->where('loai', $new)
                ->update(['loai' => $old]);
        }

        Schema::table('table_center_question_bank', function (Blueprint $table) {
            if (Schema::hasColumn('table_center_question_bank', 'pairs_json')) {
                $table->dropColumn('pairs_json');
            }

            if (Schema::hasColumn('table_center_question_bank', 'options_json')) {
                $table->dropColumn('options_json');
            }
        });

        if ('sqlite' !== DB::getDriverName()) {
            DB::statement("ALTER TABLE `table_center_question_bank` MODIFY `loai` ENUM('trac_nghiem','dien_khuyet','tu_luan','dung_sai') NOT NULL DEFAULT 'trac_nghiem'");
        }
    }
};
