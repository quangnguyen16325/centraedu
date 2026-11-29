<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('table_lopsh_roles', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('lopsh_id');
            $table->integer('sinhvien_id');
            $table->integer('role_id')->comment('1: Lớp trưởng, 2: Lớp phó, 3: Bí thư, 4: Phó bí thư, 5: Ủy viên BCH');
            $table->timestamps();

            $table->index('lopsh_id');
            $table->index('sinhvien_id');
        });

        // Data migration
        $lops = DB::table('table_lopsh')->get();
        foreach ($lops as $lop) {
            // loptruong_id: _1_2_3_
            if ($lop->loptruong_id) {
                $ids = explode('_', trim($lop->loptruong_id, '_'));
                foreach ($ids as $index => $sid) {
                    if (is_numeric($sid)) {
                        $roleId = ($index == 0) ? 1 : 2; // 1: Lớp trưởng, index > 0: Lớp phó
                        DB::table('table_lopsh_roles')->insert([
                            'lopsh_id' => $lop->id,
                            'sinhvien_id' => $sid,
                            'role_id' => $roleId,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }
            // bithu_id: _1_2_3_
            if (isset($lop->bithu_id) && $lop->bithu_id) {
                $ids = explode('_', trim($lop->bithu_id, '_'));
                foreach ($ids as $index => $sid) {
                    if (is_numeric($sid)) {
                        $roleId = ($index == 0) ? 3 : (($index == 1) ? 4 : 5); // 3: Bí thư, 4: Phó bí thư, 5: UV
                        DB::table('table_lopsh_roles')->insert([
                            'lopsh_id' => $lop->id,
                            'sinhvien_id' => $sid,
                            'role_id' => $roleId,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_lopsh_roles');
    }
};
