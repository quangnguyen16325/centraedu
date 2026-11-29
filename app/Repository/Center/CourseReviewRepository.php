<?php

namespace App\Repository\Center;

use Illuminate\Support\Facades\DB;

class CourseReviewRepository
{
    /**
     * Store or update a public program review.
     *
     * @param int $programId
     * @param int $rating
     * @param string|null $comment
     * @param int|null $leadId
     * @param string|null $studentCode
     *
     * @return void
     */
    public function upsertProgramReview(
        int $programId,
        int $rating,
        ?string $comment,
        ?int $leadId,
        ?string $studentCode
    ): void {
        $course = DB::table('table_center_khoa_hoc')
            ->where('program_id', $programId)
            ->first();

        $courseId = $course
            ? (int)$course->id
            : DB::table('table_center_khoa_hoc')->insertGetId([
                'program_id' => $programId,
                'ten' => 'Khóa học thuộc Chương trình #' . $programId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

        $query = DB::table('table_center_reviews')->where('khoa_hoc_id', $courseId);

        if (null !== $leadId) {
            $query->where('lead_id', $leadId);
        } elseif (null !== $studentCode) {
            $query->where('masv', $studentCode);
        }

        $review = $query->first();
        $values = [
            'rating' => $rating,
            'comment' => $comment,
            'is_approved' => 1,
            'updated_at' => now(),
        ];

        if ($review) {
            DB::table('table_center_reviews')
                ->where('id', $review->id)
                ->update($values);

            return;
        }

        DB::table('table_center_reviews')->insert(array_merge($values, [
            'khoa_hoc_id' => $courseId,
            'lead_id' => $leadId,
            'masv' => $studentCode,
            'created_at' => now(),
        ]));
    }

    /**
     * Check whether a student belongs to a class in the course.
     *
     * @param string $studentCode
     * @param int $courseId
     *
     * @return bool
     */
    public function studentCanReviewCourse(string $studentCode, int $courseId): bool
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'enrollment.center_lhp_id')
            ->where('enrollment.masv', $studentCode)
            ->where('enrollment.trang_thai', 0)
            ->where('class.khoa_hoc_id', $courseId)
            ->whereNull('class.deleted_at')
            ->exists();
    }

    /**
     * Get the student code linked to a lead.
     *
     * @param int $leadId
     *
     * @return string|null
     */
    public function getStudentCodeByLeadId(int $leadId): ?string
    {
        $studentCode = DB::table('table_center_leads')
            ->where('id', $leadId)
            ->value('converted_to_masv');

        return is_string($studentCode) && '' !== trim($studentCode)
            ? trim($studentCode)
            : null;
    }

    /**
     * Store a student course review and refresh the course rating.
     *
     * @param string $studentCode
     * @param int $courseId
     * @param int $rating
     * @param string|null $comment
     * @param int|null $leadId
     *
     * @return void
     */
    public function upsertStudentReview(
        string $studentCode,
        int $courseId,
        int $rating,
        ?string $comment,
        ?int $leadId = null
    ): void {
        DB::transaction(function () use ($studentCode, $courseId, $rating, $comment, $leadId): void {
            DB::table('table_center_khoa_hoc')
                ->where('id', $courseId)
                ->lockForUpdate()
                ->first();

            $review = DB::table('table_center_reviews')
                ->where('khoa_hoc_id', $courseId)
                ->where(function ($query) use ($studentCode, $leadId): void {
                    $query->where('masv', $studentCode);

                    if (null !== $leadId) {
                        $query->orWhere('lead_id', $leadId);
                    }
                })
                ->orderBy('id')
                ->first();

            $values = [
                'masv' => $studentCode,
                'rating' => $rating,
                'comment' => $comment,
                'is_approved' => 1,
                'updated_at' => now(),
            ];

            if (null !== $leadId) {
                $values['lead_id'] = $leadId;
            }

            if ($review) {
                DB::table('table_center_reviews')
                    ->where('id', $review->id)
                    ->update($values);
            } else {
                DB::table('table_center_reviews')->insert(array_merge($values, [
                    'khoa_hoc_id' => $courseId,
                    'lead_id' => $leadId,
                    'created_at' => now(),
                ]));
            }

            $average = DB::table('table_center_reviews')
                ->where('khoa_hoc_id', $courseId)
                ->where('is_approved', 1)
                ->avg('rating');

            DB::table('table_center_khoa_hoc')
                ->where('id', $courseId)
                ->update(['rating' => $average ? round((float)$average, 1) : 0]);
        });
    }
}
