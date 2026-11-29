<?php

namespace App\Constants;

/**
 * Constants for Kiem Tra Cuoi Hoc Phan.
 */
class KiemTraCuoiHocPhanConstants
{
    public const JFT_FRAMEWORK_CODE = 'jft_like';
    public const JFT_LEVEL_CODE = 'jft';
    public const JFT_SHORT_LABEL = 'JFT';
    public const JFT_EXAM_LABEL = 'JFT-Basic';
    public const JFT_TOTAL_SCORE = 250;
    public const JFT_PASS_POINTS = 145;
    public const JFT_DEFAULT_AUDIO_MAX_PLAYS = 2;
    public const JFT_BELOW_PASS_BAND = ['code' => 'below_a1', 'label' => 'Chưa đạt A1'];
    public const JFT_LEVEL_BANDS = [
        ['code' => 'a2_2', 'label' => 'A2.2', 'min_points' => 200],
        ['code' => 'a2_1', 'label' => 'A2.1', 'min_points' => 175],
        ['code' => 'a1', 'label' => 'A1', 'min_points' => 145],
    ];
    public const JFT_SECTION_TEMPLATE = [
        [
            'section_code' => 'jft_moji_goi',
            'section_name' => 'Phần 1: 文字と語彙 (Chữ và từ vựng)',
            'skill_code' => 'vocabulary',
            'question_bucket' => 'objective',
            'question_count' => 12,
            'section_score' => 62.5,
            'duration_minutes' => 15,
            'question_types' => ['CHON_MOT'],
            'instructions' => 'Từ vựng, cách đọc và cách viết chữ Hán.',
            'mondais' => [
                ['mondai_name' => 'Nhóm 1: Nhìn tranh chọn từ (câu 1-3)', 'mondai_code' => 'nhom_1', 'scoring_mode' => 'uniform', 'points_per_question' => 5.21, 'total_score' => 15.63, 'question_count' => 3],
                ['mondai_name' => 'Nhóm 2: Điền từ vào câu (câu 4-6)', 'mondai_code' => 'nhom_2', 'scoring_mode' => 'uniform', 'points_per_question' => 5.21, 'total_score' => 15.62, 'question_count' => 3],
                ['mondai_name' => 'Nhóm 3: Cách đọc chữ Hán (câu 7-9)', 'mondai_code' => 'nhom_3', 'scoring_mode' => 'uniform', 'points_per_question' => 5.21, 'total_score' => 15.63, 'question_count' => 3],
                ['mondai_name' => 'Nhóm 4: Chọn chữ Hán (câu 10-12)', 'mondai_code' => 'nhom_4', 'scoring_mode' => 'uniform', 'points_per_question' => 5.21, 'total_score' => 15.62, 'question_count' => 3],
            ],
        ],
        [
            'section_code' => 'jft_kaiwa',
            'section_name' => 'Phần 2: 会話と表現 (Hội thoại và diễn đạt)',
            'skill_code' => 'grammar',
            'question_bucket' => 'objective',
            'question_count' => 12,
            'section_score' => 62.5,
            'duration_minutes' => 15,
            'question_types' => ['CHON_MOT'],
            'instructions' => 'Ngữ pháp, cụm diễn đạt và biểu hiện giao tiếp.',
            'mondais' => [
                ['mondai_name' => 'Nhóm 5: Ngữ pháp (câu 13-16)', 'mondai_code' => 'nhom_5', 'scoring_mode' => 'uniform', 'points_per_question' => 5.21, 'total_score' => 20.83, 'question_count' => 4],
                ['mondai_name' => 'Nhóm 6: Cụm diễn đạt (câu 17-18)', 'mondai_code' => 'nhom_6', 'scoring_mode' => 'uniform', 'points_per_question' => 5.21, 'total_score' => 10.42, 'question_count' => 2],
                ['mondai_name' => 'Nhóm 7: Biểu hiện giao tiếp (câu 19-24)', 'mondai_code' => 'nhom_7', 'scoring_mode' => 'uniform', 'points_per_question' => 5.21, 'total_score' => 31.25, 'question_count' => 6],
            ],
        ],
        [
            'section_code' => 'jft_choukai',
            'section_name' => 'Phần 3: 聴解 (Nghe hiểu)',
            'skill_code' => 'listening',
            'question_bucket' => 'objective',
            'question_count' => 12,
            'section_score' => 62.5,
            'duration_minutes' => 15,
            'question_types' => ['AUDIO_TRAC_NGHIEM', 'AUDIO_CHON_TRANH', 'CHON_MOT'],
            'instructions' => 'Nghe hội thoại và thông báo, mỗi audio nghe tối đa 2 lần.',
            'mondais' => [
                ['mondai_name' => 'Nhóm 8: Nghe hiểu (câu 25-36)', 'mondai_code' => 'nhom_8', 'scoring_mode' => 'uniform', 'points_per_question' => 5.21, 'total_score' => 62.5, 'question_count' => 12],
            ],
        ],
        [
            'section_code' => 'jft_dokkai',
            'section_name' => 'Phần 4: 読解 (Đọc hiểu)',
            'skill_code' => 'reading',
            'question_bucket' => 'objective',
            'question_count' => 12,
            'section_score' => 62.5,
            'duration_minutes' => 15,
            'question_types' => ['DOC_DOAN_TRAC_NGHIEM', 'CHON_MOT'],
            'instructions' => '6 bài đọc, mỗi bài 2 câu hỏi.',
            'mondais' => [
                ['mondai_name' => 'Nhóm 9: Đọc hiểu 6 bài x 2 câu (câu 37-48)', 'mondai_code' => 'nhom_9', 'scoring_mode' => 'uniform', 'points_per_question' => 5.21, 'total_score' => 62.5, 'question_count' => 12],
            ],
        ],
    ];
    public const JLPT_BENCHMARK_CACHE_PREFIX = 'jlpt_mondai_samples:v1:';
    public const JLPT_BENCHMARK_CACHE_SECONDS = 3600;
    public const JLPT_BENCHMARK_SAMPLE_LIMIT = 200;
    public const PUBLIC_SUBMISSION_LOCK_PREFIX = 'public_exam_submission:';
    public const PUBLIC_SUBMISSION_LOCK_SECONDS = 120;
    public const PUBLIC_START_COUNTS_CACHE_PREFIX = 'public_exam_start_counts:v1:';
    public const PUBLIC_START_COUNTS_CACHE_SECONDS = 300;
    public const JLPT_PASS_POINTS = [
        'n1' => 100,
        'n2' => 90,
        'n3' => 95,
        'n4' => 90,
        'n5' => 80,
    ];
    public const JLPT_SECTION_MIN_POINTS = [
        'n1' => [
            ['skill_key' => 'knowledge', 'section_name' => 'Kiến thức ngôn ngữ', 'total_points' => 60, 'min_points' => 19],
            ['skill_key' => 'reading', 'section_name' => 'Đọc hiểu', 'total_points' => 60, 'min_points' => 19],
            ['skill_key' => 'listening', 'section_name' => 'Nghe hiểu', 'total_points' => 60, 'min_points' => 19],
        ],
        'n2' => [
            ['skill_key' => 'knowledge', 'section_name' => 'Kiến thức ngôn ngữ', 'total_points' => 60, 'min_points' => 19],
            ['skill_key' => 'reading', 'section_name' => 'Đọc hiểu', 'total_points' => 60, 'min_points' => 19],
            ['skill_key' => 'listening', 'section_name' => 'Nghe hiểu', 'total_points' => 60, 'min_points' => 19],
        ],
        'n3' => [
            ['skill_key' => 'knowledge', 'section_name' => 'Kiến thức ngôn ngữ', 'total_points' => 60, 'min_points' => 19],
            ['skill_key' => 'reading', 'section_name' => 'Đọc hiểu', 'total_points' => 60, 'min_points' => 19],
            ['skill_key' => 'listening', 'section_name' => 'Nghe hiểu', 'total_points' => 60, 'min_points' => 19],
        ],
        'n4' => [
            ['skill_key' => 'knowledge_reading', 'section_name' => 'Từ vựng, chữ Hán, ngữ pháp và đọc hiểu', 'total_points' => 120, 'min_points' => 38],
            ['skill_key' => 'listening', 'section_name' => 'Nghe hiểu', 'total_points' => 60, 'min_points' => 19],
        ],
        'n5' => [
            ['skill_key' => 'knowledge_reading', 'section_name' => 'Từ vựng, chữ Hán, ngữ pháp và đọc hiểu', 'total_points' => 120, 'min_points' => 38],
            ['skill_key' => 'listening', 'section_name' => 'Nghe hiểu', 'total_points' => 60, 'min_points' => 19],
        ],
    ];
    public const MANUAL_GRADING_TYPES = [
        'long_answer',
        'short_answer',
        'GHI_AM',
        'TAI_FILE',
        'VIDEO',
        'essay',
        'TL_NGAN',
        'TL_DAI',
        'DICH_CAU',
        'DICH_DOAN',
        'VIET_LAI_CAU',
        'SHORT_ANSWER',
        'LONG_ANSWER',
        'ESSAY',
        'TU_LUAN',
        'TU_LUAN_NGAN',
        'TU_LUAN_DAI',
        'TRA_LOI_NGAN',
        'TEXT',
    ];

    public const MANUAL_BANK_TYPES = [
        'TL_NGAN',
        'TL_DAI',
        'DICH_CAU',
        'DICH_DOAN',
        'VIET_LAI_CAU',
        'TAI_FILE',
        'GHI_AM',
        'VIDEO',
        'essay',
        'short_answer',
        'long_answer',
    ];

    public const DISPLAY_ONLY_TYPES = [
        'group_header',
    ];

    public const FILL_BLANK_QUESTION_TYPES = [
        'DIEN_KHYET',
        'KEO_THA',
        'CHON_TU_DROP',
        'KEO_THA_CHU',
    ];

    public const EXAM_MODES = [
        'basic_quiz',
        'standard_exam',
        'language_exam',
        'advanced_custom',
    ];

    public const LANGUAGE_CODES = [
        'en',
        'ko',
        'ja',
        'zh',
    ];

    public const STRUCTURE_MODES = [
        'manual',
        'template',
    ];

    public const QUESTION_BUCKETS = [
        'objective',
        'manual',
    ];

    public const NESTED_CHILD_QUESTION_TYPES = [
        'AUDIO_TRAC_NGHIEM',
        'DOC_DOAN_TRAC_NGHIEM',
    ];

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_CLOSED = 'closed';
    public const EXAM_ROUND_CATEGORY_SLUG = 'dot-thi';

    public const RESULT_STATUS_PASS = 'pass';
    public const RESULT_STATUS_FAIL = 'fail';
    public const RESULT_STATUS_PENDING = 'pending';
    public const RESULT_STATUS_NEW = 'new';

    public const QUESTION_TYPE_MAPPINGS = [
        'TRAC_NGHIEM' => 'SINGLE',
        'CHON_MOT' => 'SINGLE',
        'TN1' => 'SINGLE',
        '1_LUA_CHON' => 'SINGLE',
        'SINGLE' => 'SINGLE',
        'TRUE_FALSE' => 'DUNG_SAI',
        'DUNG_SAI' => 'DUNG_SAI',
        'CHON_NHIEU' => 'MULTIPLE',
        'TN2' => 'MULTIPLE',
        'NHIEU_LUA_CHON' => 'MULTIPLE',
        'MULTIPLE' => 'MULTIPLE',
        'NOI' => 'MATCHING',
        'MATCHING' => 'MATCHING',
        'TL_NGAN' => 'SHORT_ANSWER',
        'DICH_CAU' => 'SHORT_ANSWER',
        'VIET_LAI_CAU' => 'SHORT_ANSWER',
        'SHORT_ANSWER' => 'SHORT_ANSWER',
        'TU_LUAN_NGAN' => 'SHORT_ANSWER',
        'TL_DAI' => 'LONG_ANSWER',
        'DICH_DOAN' => 'LONG_ANSWER',
        'LONG_ANSWER' => 'LONG_ANSWER',
        'ESSAY' => 'LONG_ANSWER',
        'TU_LUAN' => 'LONG_ANSWER',
        'TU_LUAN_DAI' => 'LONG_ANSWER',
        'GROUP_HEADER' => 'GROUP_HEADER',
    ];

    public const MANUAL_QUESTION_TYPES = [
        'SHORT_ANSWER',
        'LONG_ANSWER',
        'GHI_AM',
        'TAI_FILE',
        'VIDEO',
    ];

    public const QUESTION_TYPE_ALIASES = [
        'SINGLE' => ['SINGLE', 'CHON_MOT', 'DUNG_SAI', 'TN1', '1_LUA_CHON', 'TRAC_NGHIEM'],
        'TRAC_NGHIEM' => ['TRAC_NGHIEM', 'SINGLE', 'CHON_MOT', 'DUNG_SAI', 'TN1', '1_LUA_CHON'],
        'CHON_MOT' => ['CHON_MOT', 'SINGLE', 'TN1', '1_LUA_CHON', 'TRAC_NGHIEM'],
        'DUNG_SAI' => ['DUNG_SAI', 'SINGLE', 'CHON_MOT', 'TN1', '1_LUA_CHON', 'TRAC_NGHIEM'],
        'CHON_HINH_ANH' => ['CHON_HINH_ANH', 'CHON_MOT', 'SINGLE', 'TN1', '1_LUA_CHON', 'TRAC_NGHIEM'],
        'MULTIPLE' => ['MULTIPLE', 'CHON_NHIEU', 'TN2', 'NHIEU_LUA_CHON'],
        'CHON_NHIEU' => ['CHON_NHIEU', 'MULTIPLE', 'TN2', 'NHIEU_LUA_CHON'],
        'MATCHING' => ['MATCHING', 'NOI'],
        'NOI' => ['NOI', 'MATCHING'],
        'SHORT_ANSWER' => ['SHORT_ANSWER', 'TL_NGAN', 'DICH_CAU', 'VIET_LAI_CAU'],
        'TU_LUAN_NGAN' => ['TU_LUAN_NGAN', 'SHORT_ANSWER', 'TL_NGAN', 'DICH_CAU', 'VIET_LAI_CAU'],
        'TL_NGAN' => ['TL_NGAN', 'SHORT_ANSWER', 'DICH_CAU', 'VIET_LAI_CAU'],
        'DICH_CAU' => ['DICH_CAU', 'TL_NGAN', 'SHORT_ANSWER', 'VIET_LAI_CAU'],
        'VIET_LAI_CAU' => ['VIET_LAI_CAU', 'TL_NGAN', 'SHORT_ANSWER', 'DICH_CAU'],
        'LONG_ANSWER' => ['LONG_ANSWER', 'TL_DAI', 'DICH_DOAN', 'ESSAY'],
        'TU_LUAN' => ['TU_LUAN', 'LONG_ANSWER', 'TL_DAI', 'DICH_DOAN', 'ESSAY'],
        'TU_LUAN_DAI' => ['TU_LUAN_DAI', 'LONG_ANSWER', 'TL_DAI', 'DICH_DOAN', 'ESSAY'],
        'TL_DAI' => ['TL_DAI', 'LONG_ANSWER', 'DICH_DOAN', 'ESSAY'],
        'DICH_DOAN' => ['DICH_DOAN', 'TL_DAI', 'LONG_ANSWER', 'ESSAY'],
    ];
}
