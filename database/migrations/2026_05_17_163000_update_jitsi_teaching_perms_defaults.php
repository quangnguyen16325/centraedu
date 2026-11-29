<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $defaultTeacher = json_encode(\App\Services\JitsiService::DEFAULT_TEACHER_PERMS);
        $defaultStudent = json_encode(\App\Services\JitsiService::DEFAULT_STUDENT_PERMS);

        // Update all existing Jitsi classroom configs to include new teaching perms.
        // Merges new keys into existing JSON without overwriting manual customizations.
        $configs = DB::table('table_center_classroom_config')
            ->where('room_type', 'jitsi')
            ->get(['id', 'jitsi_teacher_perms', 'jitsi_student_perms']);

        foreach ($configs as $cfg) {
            $existingTeacher = $cfg->jitsi_teacher_perms
                ? (json_decode($cfg->jitsi_teacher_perms, true) ?? [])
                : [];
            $existingStudent = $cfg->jitsi_student_perms
                ? (json_decode($cfg->jitsi_student_perms, true) ?? [])
                : [];

            // Merge: new keys added with defaults, existing keys preserved
            $newTeacher = array_merge(\App\Services\JitsiService::DEFAULT_TEACHER_PERMS, $existingTeacher);
            $newStudent = array_merge(\App\Services\JitsiService::DEFAULT_STUDENT_PERMS, $existingStudent);

            DB::table('table_center_classroom_config')
                ->where('id', $cfg->id)
                ->update([
                    'jitsi_teacher_perms' => json_encode($newTeacher),
                    'jitsi_student_perms' => json_encode($newStudent),
                    'updated_at' => now(),
                ]);
        }
    }

    public function down(): void
    {
        // No rollback needed - new keys would simply be ignored by older code
    }
};
