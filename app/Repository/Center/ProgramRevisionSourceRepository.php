<?php

namespace App\Repository\Center;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;

class ProgramRevisionSourceRepository
{
    private const TABLES = [
        'program' => 'table_center_program',
        'program_subject' => 'table_center_program_hocphan',
        'program_cdr' => 'table_center_program_cdr',
        'faq' => 'table_center_faq',
        'certificate_template' => 'table_center_cert_template',
        'subject' => 'table_center_monhoc',
        'lesson' => 'table_center_baigiang',
        'lesson_version' => 'table_center_baigiang_versions',
        'document' => 'table_center_tailieu',
        'homework' => 'table_center_bai_tap',
        'homework_item' => 'table_center_bai_tap_items',
        'homework_file' => 'table_center_bai_tap_files',
        'homework_question' => 'table_center_bai_tap_questions',
        'template_exam' => 'table_center_de_thi',
        'question' => 'table_center_question_bank',
        'question_group' => 'table_center_question_group',
        'question_group_item' => 'table_center_question_group_item',
        'program_exam' => 'table_center_program_exam',
        'center_exam' => 'table_center_exam',
        'center_exam_question' => 'table_center_exam_question',
        'center_exam_answer' => 'table_center_exam_answer',
        'program_survey' => 'table_center_program_survey',
        'survey' => 'table_center_survey',
        'survey_question' => 'table_center_survey_question',
    ];

    private const COLUMNS = [
        'program' => [
            'id', 'ma', 'ten', 'tac_gia', 'mota', 'video_intro_url', 'gia_tu', 'danh_muc_id',
            'level', 'muc_tieu', 'diem_manh', 'so_buoi_hoc', 'so_buoi_nghi_toi_da',
            'so_ngay_bao_luu', 'quy_dinh_dang_ky', 'yeu_cau_chuong_trinh',
            'dieu_kien_tot_nghiep', 'completion_config_id', 'cert_name', 'cert_desc', 'cert_template_id',
            'cert_required_subjects', 'coordinates_json', 'cert_bg_image', 'tags',
            'thumbnail', 'trang_thai', 'category_id', 'program_line', 'updated_at',
        ],
        'program_subject' => [
            'id', 'program_id', 'id_hocphan', 'thu_tu', 'bat_buoc', 'sessions_json', 'giao_trinh_files', 'updated_at',
        ],
        'program_cdr' => ['id', 'program_id', 'ten_cdr', 'noidung', 'thu_tu', 'updated_at'],
        'faq' => [
            'id', 'cau_hoi', 'tra_loi', 'program_id', 'monhoc_id', 'thu_tu',
            'is_active', 'updated_at',
        ],
        'certificate_template' => [
            'id', 'ten', 'description', 'visibility', 'html_content',
            'coordinates_json', 'template_file_path', 'template_file_name',
            'template_file_mime', 'template_file_size', 'orientation',
            'paper_size', 'updated_at',
        ],
        'subject' => [
            'id', 'ma_monhoc', 'ten_monhoc', 'mo_ta', 'so_tin_chi', 'so_tiet_ly_thuyet',
            'so_tiet_thuc_hanh', 'so_buoi', 'category_id', 'is_active', 'sessions_json',
            'giao_trinh_files', 'updated_at',
        ],
        'lesson' => [
            'id', 'ten', 'mo_ta', 'payload', 'loai', 'scorm_version', 'scorm_entry_point',
            'scorm_package_url', 'scorm_manifest_data', 'url', 'file_path', 'file_name',
            'thumbnail', 'tags', 'duration_seconds', 'monhoc_id', 'center_lhp_id',
            'is_active', 'sort_order', 'category_id', 'storage_type', 'r2_key',
            'hls_master_path', 'hls_key_id', 'updated_at',
        ],
        'lesson_version' => [
            'id', 'baigiang_id', 'version_number', 'file_path', 'r2_key', 'url',
            'storage_type', 'file_name', 'file_size_bytes', 'duration_seconds',
            'is_current', 'created_at',
        ],
        'document' => [
            'id', 'ten', 'mo_ta', 'payload', 'loai', 'file_path', 'file_name',
            'file_size', 'monhoc_id', 'program_id', 'is_public', 'category_id', 'updated_at',
        ],
        'homework' => [
            'id', 'ten', 'mo_ta', 'program_id', 'hocphan_id', 'baigiang_id',
            'grade_method', 'enable_ai_grade', 'rubric', 'total_score', 'ti_le_dat',
            'max_attempts', 'monhoc_id', 'file_path', 'file_name', 'trang_thai',
            'loai_bai_tap', 'quiz_structure_type', 'total_questions',
            'auto_question_count', 'essay_question_count', 'max_file_size',
            'allowed_file_types', 'updated_at',
        ],
        'homework_item' => [
            'id', 'bai_tap_id', 'noi_dung', 'ghi_chu', 'thu_tu', 'updated_at',
        ],
        'homework_file' => [
            'id', 'bai_tap_id', 'file_name', 'file_path', 'ghi_chu', 'thu_tu', 'updated_at',
        ],
        'homework_question' => [
            'id', 'bai_tap_id', 'ref_source', 'ref_value', 'question_key',
            'question_id', 'question_type', 'score', 'auto_gradeable',
            'content_snapshot', 'options_snapshot', 'answer_key_json', 'thu_tu',
            'updated_at',
        ],
        'template_exam' => [
            'id', 'visibility', 'ten', 'mo_ta', 'monhoc_id', 'category_id',
            'thoi_gian_phut', 'so_lan_thi_toi_da', 'so_cau', 'diem_toi_da', 'ti_le_dat',
            'diem_sai', 'diem_dung', 'phan_bo_de', 'phan_bo_tb', 'phan_bo_kho',
            'nguon_cau_hoi', 'loai', 'shuffle', 'loai_bai_thi', 'trang_thai_lam',
            'noi_dung_json', 'is_active', 'updated_at',
        ],
        'question' => [
            'id', 'parent_id', 'noi_dung', 'loai', 'do_kho', 'dap_an_a', 'dap_an_b',
            'dap_an_c', 'dap_an_d', 'options_json', 'pairs_json', 'dap_an_dung',
            'giai_thich', 'monhoc_id', 'chuong', 'tag', 'trang_thai', 'is_public',
            'access_scope', 'media_file', 'file_dinh_kem', 'mo_ta', 'updated_at',
        ],
        'question_group' => [
            'id', 'ten_nhom', 'tieu_de', 'file_dinh_kem', 'so_cau_tron', 'mo_ta',
            'monhoc_id', 'updated_at',
        ],
        'question_group_item' => [
            'id', 'group_id', 'question_id', 'loai_cau_hoi', 'do_kho', 'noi_dung',
            'file_dinh_kem', 'media_files', 'dap_an', 'thu_tu',
        ],
        'program_exam' => ['id', 'program_id', 'exam_id', 'thu_tu', 'created_at'],
        'center_exam' => [
            'id', 'exam_code', 'title', 'description', 'duration_minutes',
            'max_attempts', 'pass_score', 'pass_points', 'start_time', 'end_time',
            'status', 'is_active', 'mc_count', 'essay_count', 'pct_easy',
            'pct_medium', 'pct_hard', 'multiple_choice_score', 'essay_score',
            'total_score', 'exam_type', 'exam_kind', 'exam_mode', 'language_code',
            'framework_code', 'level_code', 'structure_mode', 'question_generation_mode',
            'config_json', 'doing_status', 'audience_mode', 'publish_grade', 'updated_at',
        ],
        'center_exam_question' => [
            'id', 'parent_id', 'exam_id', 'mondai_id', 'section_code', 'type',
            'content', 'explanation', 'points', 'options_json', 'sort_order',
            'group_ref_id', 'group_file', 'group_media_files', 'updated_at',
        ],
        'center_exam_answer' => [
            'id', 'question_id', 'content', 'match_content', 'is_correct', 'sort_order',
            'updated_at',
        ],
        'program_survey' => ['id', 'program_id', 'survey_id', 'thu_tu', 'created_at'],
        'survey' => [
            'id', 'ten', 'mo_ta', 'program_id', 'trang_thai', 'ngay_bat_dau',
            'ngay_ket_thuc', 'updated_at',
        ],
        'survey_question' => [
            'id', 'survey_id', 'noi_dung', 'loai', 'options', 'thu_tu', 'required',
        ],
    ];

    private array $availableColumns = [];

    /**
     * Read a curriculum source row for an immutable revision.
     *
     * @param string $type
     * @param int $id
     *
     * @return array|null
     */
    public function find(string $type, int $id): ?array
    {
        $table = $this->tableFor($type);
        $row = DB::table($table)->where('id', $id)->first($this->columnsFor($type));

        return $row ? (array)$row : null;
    }

    /**
     * Read curriculum source rows using an allowed relationship column.
     *
     * @param string $type
     * @param string $field
     * @param array $ids
     *
     * @return array
     */
    public function listByIds(string $type, string $field, array $ids): array
    {
        if (empty($ids)) {
            return [];
        }

        $table = $this->tableFor($type);
        $allowedFields = [
            'id', 'program_id', 'id_hocphan', 'monhoc_id', 'baigiang_id',
            'group_id', 'exam_id', 'question_id', 'survey_id', 'bai_tap_id',
            'parent_id',
        ];

        if (!in_array($field, $allowedFields, true)
            || !in_array($field, $this->availableColumnsFor($type), true)) {
            throw new InvalidArgumentException('Unsupported revision source relationship.');
        }

        return DB::table($table)
            ->whereIn($field, array_values(array_unique(array_map('intval', $ids))))
            ->orderBy('id')
            ->get($this->columnsFor($type))
            ->map(fn (object $row): array => (array)$row)
            ->all();
    }

    /**
     * Resolve a supported curriculum source table.
     *
     * @param string $type
     *
     * @return string
     */
    private function tableFor(string $type): string
    {
        if (!isset(self::TABLES[$type])) {
            throw new InvalidArgumentException('Unsupported revision source type.');
        }

        return self::TABLES[$type];
    }

    /**
     * Select content columns present in the deployed schema.
     *
     * @param string $type
     *
     * @return array
     */
    private function columnsFor(string $type): array
    {
        $columns = array_values(array_intersect(
            self::COLUMNS[$type],
            $this->availableColumnsFor($type)
        ));

        if (!in_array('id', $columns, true)) {
            throw new InvalidArgumentException('Revision source has no identifier.');
        }

        return $columns;
    }

    /**
     * Cache available source columns for a revision capture.
     *
     * @param string $type
     *
     * @return array
     */
    private function availableColumnsFor(string $type): array
    {
        if (!isset($this->availableColumns[$type])) {
            $this->availableColumns[$type] = Schema::getColumnListing($this->tableFor($type));
        }

        return $this->availableColumns[$type];
    }
}
