@php
use App\Constants\KiemTraCuoiHocPhanConstants;
@endphp
    <script>
        const examStructureAudit = @json($structureAudit);
        @if($errors->has('content_translations'))
        document.addEventListener('DOMContentLoaded', function() {
            showQuestionToast(@json($errors->first('content_translations')), 'error');
        });
        @endif
        const examMCPoint = {{ $exam-> mc_count > 0 ? (float)$exam -> multiple_choice_score / $exam -> mc_count : 1 }};
        const examEssayPoint = {{ $exam-> essay_count > 0 ? (float)$exam -> essay_score / $exam -> essay_count : 1 }};
        const manualTypes = ['TL_DAI', 'TL_NGAN', 'DICH_CAU', 'DICH_DOAN', 'VIET_LAI_CAU', 'GHI_AM', 'TAI_FILE', 'VIDEO'];
        const editQuestionTypeChoices = [
            { value: 'CHON_MOT', label: '1 đáp án đúng', bucket: 'objective' },
            { value: 'CHON_NHIEU', label: 'Nhiều đáp án đúng', bucket: 'objective' },
            { value: 'DUNG_SAI', label: 'Đúng / Sai', bucket: 'objective' },
            { value: 'NOI', label: 'Câu hỏi nối', bucket: 'objective' },
            { value: 'DIEN_KHYET', label: 'Điền chỗ trống', bucket: 'objective' },
            { value: 'KEO_THA', label: 'Kéo thả', bucket: 'objective' },
            { value: 'KEO_THA_CHU', label: 'Sắp xếp câu / từ', bucket: 'objective' },
            { value: 'CHON_TU_DROP', label: 'Dropdown từ', bucket: 'objective' },
            { value: 'VUNG_NONG', label: 'Hotspot', bucket: 'objective' },
            { value: 'CHON_HINH_ANH', label: 'Chọn hình ảnh', bucket: 'objective' },
            { value: 'AUDIO_CHON_TRANH', label: 'Nghe audio chọn tranh', bucket: 'objective' },
            { value: 'AUDIO_TRAC_NGHIEM', label: 'Nghe audio chọn câu trắc nghiệm', bucket: 'objective' },
            { value: 'DOC_DOAN_TRAC_NGHIEM', label: 'Đọc đoạn văn + trắc nghiệm', bucket: 'objective' },
            { value: 'TL_NGAN', label: 'Tự luận ngắn', bucket: 'manual' },
            { value: 'TL_DAI', label: 'Tự luận dài', bucket: 'manual' },
            { value: 'DICH_CAU', label: 'Dịch câu', bucket: 'manual' },
            { value: 'DICH_DOAN', label: 'Dịch đoạn', bucket: 'manual' },
            { value: 'VIET_LAI_CAU', label: 'Viết lại câu', bucket: 'manual' },
            { value: 'TAI_FILE', label: 'Tải file', bucket: 'manual' },
            { value: 'GHI_AM', label: 'Ghi âm', bucket: 'manual' }
        ];
        const editQuestionTypeLabels = editQuestionTypeChoices.reduce((acc, item) => {
            acc[item.value] = item.label;
            return acc;
        }, {});
        const structuredSectionRules = @json($initialEditSections);
        const mondaiImportCounts = @json($mondaiImportCounts);
        const groupImportCounts = @json(collect($questionGroups ?? [])->mapWithKeys(fn ($group) => [(int) $group->id => (int) ($group->so_cau ?? 0)])->all());
        const editDefaultTypesByBucket = {
            objective: ['CHON_MOT'],
            manual: ['TL_NGAN']
        };
        const structuredSectionRuleMap = (Array.isArray(structuredSectionRules) ? structuredSectionRules : []).reduce((acc, section) => {
            const code = String(section?.section_code || '').trim();

            if (code) {
                acc[code] = Object.assign({}, section, {
                    question_bucket: String(section?.question_bucket || 'objective'),
                    question_types: editNormalizeTypes(section?.question_types || []),
                });
            }

            return acc;
        }, {});

        function editBucketLabel(bucket) {
            return bucket === 'manual' ? 'Tự luận / chấm tay' : 'Trắc nghiệm / tự động';
        }

        function getQuestionTypeMeta(questionType) {
            const normalizedType = String(questionType || '').trim().toUpperCase();
            const matched = editQuestionTypeChoices.find((choice) => choice.value === normalizedType);

            if (matched) {
                return matched;
            }

            return {
                value: normalizedType,
                label: editQuestionTypeLabels[normalizedType] || normalizedType,
                bucket: manualTypes.includes(normalizedType) ? 'manual' : 'objective',
            };
        }

        function questionTypeAliasesForSection(questionType) {
            const normalizedType = String(questionType || '').trim().toUpperCase();

            switch (normalizedType) {
                case 'SINGLE':
                case 'CHON_MOT':
                    return ['SINGLE', 'CHON_MOT', 'DUNG_SAI', 'TN1', '1_LUA_CHON', 'TRAC_NGHIEM'];
                case 'DUNG_SAI':
                    return ['DUNG_SAI', 'SINGLE', 'CHON_MOT', 'TN1', '1_LUA_CHON', 'TRAC_NGHIEM'];
                case 'MULTIPLE':
                case 'CHON_NHIEU':
                    return ['MULTIPLE', 'CHON_NHIEU', 'TN2', 'NHIEU_LUA_CHON'];
                case 'MATCHING':
                case 'NOI':
                    return ['MATCHING', 'NOI'];
                case 'SHORT_ANSWER':
                case 'TL_NGAN':
                    return ['SHORT_ANSWER', 'TL_NGAN', 'DICH_CAU', 'VIET_LAI_CAU'];
                case 'DICH_CAU':
                    return ['DICH_CAU', 'TL_NGAN', 'SHORT_ANSWER', 'VIET_LAI_CAU'];
                case 'VIET_LAI_CAU':
                    return ['VIET_LAI_CAU', 'TL_NGAN', 'SHORT_ANSWER', 'DICH_CAU'];
                case 'LONG_ANSWER':
                case 'TL_DAI':
                    return ['LONG_ANSWER', 'TL_DAI', 'DICH_DOAN', 'ESSAY'];
                case 'DICH_DOAN':
                    return ['DICH_DOAN', 'TL_DAI', 'LONG_ANSWER', 'ESSAY'];
                default:
                    return [normalizedType];
            }
        }

        function getStructuredSectionRule(sectionCode) {
            const normalizedCode = String(sectionCode || '').trim();
            return normalizedCode ? (structuredSectionRuleMap[normalizedCode] || null) : null;
        }

        function sectionAllowsQuestionTypeClient(section, questionType) {
            if (!section) {
                return false;
            }

            const typeMeta = getQuestionTypeMeta(questionType);

            if ((section.question_bucket || 'objective') !== typeMeta.bucket) {
                return false;
            }

            const allowedTypes = editNormalizeTypes(section.question_types || []);

            if (allowedTypes.length === 0) {
                return true;
            }

            const aliases = questionTypeAliasesForSection(questionType);
            return allowedTypes.some((type) => aliases.includes(type));
        }

        function getAllowedQuestionTypesForSection(sectionCode) {
            const section = getStructuredSectionRule(sectionCode);

            if (!section) {
                return [];
            }

            const bucketChoices = getEditQuestionTypeChoicesForBucket(section.question_bucket || 'objective');
            return bucketChoices
                .filter((choice) => sectionAllowsQuestionTypeClient(section, choice.value))
                .map((choice) => choice.value);
        }

        function setQuestionPlacementAlert(message, tone = 'info') {
            const alertBox = document.getElementById('fSectionLogicAlert');

            if (!alertBox) {
                return;
            }

            if (!message) {
                alertBox.style.display = 'none';
                alertBox.innerHTML = '';
                return;
            }

            const tones = {
                info: { background: '#eff6ff', border: '#bfdbfe', color: '#1d4ed8' },
                success: { background: '#ecfdf5', border: '#86efac', color: '#166534' },
                error: { background: '#fef2f2', border: '#fecaca', color: '#b91c1c' },
            };
            const theme = tones[tone] || tones.info;

            alertBox.style.display = 'block';
            alertBox.style.background = theme.background;
            alertBox.style.borderColor = theme.border;
            alertBox.style.color = theme.color;
            alertBox.innerHTML = message;
        }

        function isEditingQuestionForm() {
            const action = document.getElementById('questionForm')?.action || '';
            return /\/cau-hoi\/\d+\/sua(?:\?.*)?$/i.test(action);
        }

        function validateQuestionPlacementClient(questionType, sectionCode = '', requireSection = false) {
            if (!hasStructuredSections) {
                return { ok: true, message: '' };
            }

            const resolvedSectionCode = String(sectionCode || '').trim();

            if (!resolvedSectionCode) {
                return {
                    ok: !requireSection,
                    message: 'Đề này có các phần thi. Hãy chọn phần thi trước khi lưu câu hỏi.',
                    tone: 'error',
                };
            }

            const section = getStructuredSectionRule(resolvedSectionCode);

            if (!section) {
                return {
                    ok: false,
                    message: 'Phần thi đang chọn không còn hợp lệ. Vui lòng chọn lại trong khung cấu trúc đề.',
                    tone: 'error',
                };
            }

            const typeMeta = getQuestionTypeMeta(questionType);

            if ((section.question_bucket || 'objective') !== typeMeta.bucket) {
                return {
                    ok: false,
                    message: `Phần thi <strong>${editEscapeHtml(section.section_name || resolvedSectionCode)}</strong> chỉ nhận câu hỏi nhóm <strong>${editBucketLabel(section.question_bucket || 'objective')}</strong>, nên không thể dùng loại <strong>${editEscapeHtml(typeMeta.label)}</strong>.`,
                    tone: 'error',
                };
            }

            if (!sectionAllowsQuestionTypeClient(section, questionType)) {
                return {
                    ok: false,
                    message: `Phần thi <strong>${editEscapeHtml(section.section_name || resolvedSectionCode)}</strong> hiện chỉ nhận: <strong>${editEscapeHtml(editFormatTypeSummary(section.question_types || []))}</strong>.`,
                    tone: 'error',
                };
            }

            return {
                ok: true,
                message: `Câu hỏi này sẽ được lưu vào phần thi <strong>${editEscapeHtml(section.section_name || resolvedSectionCode)}</strong> thuộc nhóm <strong>${editBucketLabel(section.question_bucket || 'objective')}</strong>.`,
                tone: 'success',
            };
        }

        function renderQuestionPlacementNotice() {
            if (!hasStructuredSections) {
                setQuestionPlacementAlert('');
                return true;
            }

            const typeField = document.getElementById('fLoai');
            const sectionField = document.getElementById('fSectionCode');
            const isEditing = isEditingQuestionForm();
            const selectedSectionCode = sectionField ? String(sectionField.value || '').trim() : '';

            if (isEditing && !selectedSectionCode) {
                setQuestionPlacementAlert(
                    'Câu hỏi này chưa được gắn với phần thi. Khi lưu, hệ thống sẽ tự chọn phần thi phù hợp theo cấu trúc đề hiện tại.',
                    'info'
                );
                return true;
            }

            const validation = validateQuestionPlacementClient(
                typeField ? typeField.value : '',
                selectedSectionCode,
                true
            );

            setQuestionPlacementAlert(validation.message, validation.ok ? 'success' : validation.tone || 'error');
            return validation.ok;
        }

        function syncQuestionTypeForSelectedSection(useFallbackType = false) {
            const typeField = document.getElementById('fLoai');
            const sectionField = document.getElementById('fSectionCode');

            if (!typeField || !sectionField || !sectionField.value) {
                renderQuestionPlacementNotice();
                return;
            }

            const validation = validateQuestionPlacementClient(typeField.value, sectionField.value, false);

            if (!validation.ok && useFallbackType) {
                const allowedTypes = getAllowedQuestionTypesForSection(sectionField.value);

                if (allowedTypes.length > 0) {
                    typeField.value = allowedTypes[0];
                    updateAnswerFields();
                    return;
                }
            }

            renderQuestionPlacementNotice();
        }
        const editFrameworks = {
            basic_quiz: [
                { value: 'basic_quiz', label: 'Bài tập trắc nghiệm cơ bản' },
                { value: 'practice_set', label: 'Bộ luyện tập' },
                { value: 'custom', label: 'Tùy chỉnh' }
            ],
            standard_exam: [
                { value: 'standard_exam', label: 'Đề kiểm tra chuẩn' },
                { value: 'internal_standard', label: 'Khung nội bộ' },
                { value: 'custom', label: 'Tùy chỉnh' }
            ],
            advanced_custom: [
                { value: 'advanced_custom', label: 'Tùy chỉnh nâng cao' },
                { value: 'internal_standard', label: 'Khung nội bộ' },
                { value: 'custom', label: 'Tùy chỉnh hoàn toàn' }
            ],
            language_exam: {
                en: [
                    { value: 'internal_standard', label: 'Chuẩn nội bộ tiếng Anh' },
                    { value: 'toeic_like', label: 'TOEIC-like' },
                    { value: 'custom', label: 'Tùy chỉnh' }
                ],
                ja: [
                    { value: 'internal_standard', label: 'Chuẩn nội bộ tiếng Nhật' },
                    { value: 'jlpt_like', label: 'JLPT-like' },
                    { value: 'jft_like', label: 'JFT-like' },
                    { value: 'custom', label: 'Tùy chỉnh' }
                ],
                ko: [
                    { value: 'internal_standard', label: 'Chuẩn nội bộ tiếng Hàn' },
                    { value: 'topik_like', label: 'TOPIK-like' },
                    { value: 'custom', label: 'Tùy chỉnh' }
                ],
                zh: [
                    { value: 'internal_standard', label: 'Chuẩn nội bộ tiếng Trung' },
                    { value: 'hsk_like', label: 'HSK-like' },
                    { value: 'custom', label: 'Tùy chỉnh' }
                ]
            }
        };
        const editLevels = {
            default: [
                { value: 'foundation', label: 'Foundation' },
                { value: 'intermediate', label: 'Intermediate' },
                { value: 'advanced', label: 'Advanced' }
            ],
            en: [
                { value: 'starter', label: 'Starter' },
                { value: 'elementary', label: 'Elementary' },
                { value: 'intermediate', label: 'Intermediate' },
                { value: 'upper_intermediate', label: 'Upper Intermediate' },
                { value: 'advanced', label: 'Advanced' }
            ],
            ja: [
                { value: 'n5', label: 'JLPT N5' },
                { value: 'n4', label: 'JLPT N4' },
                { value: 'n3', label: 'JLPT N3' },
                { value: 'n2', label: 'JLPT N2' },
                { value: 'n1', label: 'JLPT N1' },
                { value: 'jft', label: 'JFT-Basic' }
            ],
            ko: [
                { value: 'topik1', label: 'TOPIK I' },
                { value: 'topik2', label: 'TOPIK II' },
                { value: 'beginner', label: 'Beginner' },
                { value: 'intermediate', label: 'Intermediate' },
                { value: 'advanced', label: 'Advanced' }
            ],
            zh: [
                { value: 'hsk1', label: 'HSK 1' },
                { value: 'hsk2', label: 'HSK 2' },
                { value: 'hsk3', label: 'HSK 3' },
                { value: 'hsk4', label: 'HSK 4' },
                { value: 'hsk5', label: 'HSK 5' },
                { value: 'hsk6', label: 'HSK 6' }
            ]
        };
        const editSuggestedStructures = {
            basic_quiz: [
                { section_code: 'quiz_objective', section_name: 'Phần trắc nghiệm tổng hợp', skill_code: 'general', question_bucket: 'objective', question_count: 10, section_score: 10, duration_minutes: 20, question_types: ['CHON_MOT', 'CHON_NHIEU', 'DUNG_SAI', 'DOC_DOAN_TRAC_NGHIEM'], instructions: '' }
            ],
            standard_exam: {
                multiple_choice: [
                    { section_code: 'objective_core', section_name: 'Phần trắc nghiệm', skill_code: 'general', question_bucket: 'objective', question_count: 20, section_score: 10, duration_minutes: 30, question_types: ['CHON_MOT', 'CHON_NHIEU', 'DUNG_SAI', 'DOC_DOAN_TRAC_NGHIEM'], instructions: '' }
                ],
                essay: [
                    { section_code: 'manual_core', section_name: 'Phần tự luận', skill_code: 'writing', question_bucket: 'manual', question_count: 2, section_score: 10, duration_minutes: 45, question_types: ['TL_NGAN', 'TL_DAI'], instructions: '' }
                ],
                mixed: [
                    { section_code: 'objective_core', section_name: 'Phần trắc nghiệm', skill_code: 'general', question_bucket: 'objective', question_count: 15, section_score: 6, duration_minutes: 20, question_types: ['CHON_MOT', 'CHON_NHIEU', 'DUNG_SAI', 'DOC_DOAN_TRAC_NGHIEM'], instructions: '' },
                    { section_code: 'manual_core', section_name: 'Phần tự luận', skill_code: 'writing', question_bucket: 'manual', question_count: 2, section_score: 4, duration_minutes: 25, question_types: ['TL_NGAN', 'TL_DAI'], instructions: '' }
                ]
            },
            language_exam: {
                en: {
                    internal_standard: [
                        { section_code: 'listening', section_name: 'Listening', skill_code: 'listening', question_bucket: 'objective', question_count: 10, section_score: 3, duration_minutes: 15, question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'], instructions: 'Nghe hiểu theo câu hoặc hội thoại ngắn.' },
                        { section_code: 'reading', section_name: 'Reading', skill_code: 'reading', question_bucket: 'objective', question_count: 12, section_score: 4, duration_minutes: 20, question_types: ['CHON_MOT', 'DUNG_SAI', 'NOI', 'DOC_DOAN_TRAC_NGHIEM'], instructions: 'Đọc hiểu và ngữ pháp tiếng Anh.' },
                        { section_code: 'writing', section_name: 'Writing', skill_code: 'writing', question_bucket: 'manual', question_count: 1, section_score: 3, duration_minutes: 25, question_types: ['TL_DAI', 'VIET_LAI_CAU'], instructions: 'Viết đoạn hoặc viết lại câu.' }
                    ],
                    toeic_like: [
                        { section_code: 'part1', section_name: 'Part 1 - Picture Description', skill_code: 'listening', question_bucket: 'objective', question_count: 6, section_score: 1.5, duration_minutes: 8, question_types: ['AUDIO_TRAC_NGHIEM'], instructions: 'Nghe tranh kiểu TOEIC Part 1.' },
                        { section_code: 'part2', section_name: 'Part 2 - Question Response', skill_code: 'listening', question_bucket: 'objective', question_count: 10, section_score: 2, duration_minutes: 10, question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'], instructions: 'Nghe câu hỏi và chọn phản hồi.' },
                        { section_code: 'part3_4', section_name: 'Part 3-4 - Conversations & Talks', skill_code: 'listening', question_bucket: 'objective', question_count: 12, section_score: 2.5, duration_minutes: 12, question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT', 'CHON_NHIEU'], instructions: 'Nghe hội thoại/bài nói ngắn.' },
                        { section_code: 'part5', section_name: 'Part 5 - Incomplete Sentences', skill_code: 'grammar', question_bucket: 'objective', question_count: 10, section_score: 2, duration_minutes: 12, question_types: ['CHON_MOT', 'DUNG_SAI'], instructions: 'Ngữ pháp và từ vựng.' },
                        { section_code: 'part6_7', section_name: 'Part 6-7 - Reading', skill_code: 'reading', question_bucket: 'objective', question_count: 10, section_score: 2, duration_minutes: 18, question_types: ['CHON_MOT', 'CHON_NHIEU', 'NOI', 'DOC_DOAN_TRAC_NGHIEM'], instructions: 'Đọc hiểu đoạn ngắn và đoạn dài.' }
                    ]
                },
                ja: {
                    internal_standard: [
                        { section_code: 'vocabulary', section_name: 'Từ vựng & Kanji', skill_code: 'vocabulary', question_bucket: 'objective', question_count: 10, section_score: 2.5, duration_minutes: 12, question_types: ['CHON_MOT', 'DUNG_SAI'], instructions: 'Nhận diện Kanji, từ vựng và cách đọc.' },
                        { section_code: 'grammar', section_name: 'Ngữ pháp', skill_code: 'grammar', question_bucket: 'objective', question_count: 10, section_score: 2.5, duration_minutes: 12, question_types: ['CHON_MOT', 'CHON_TU_DROP'], instructions: 'Trợ từ, cấu trúc câu.' },
                        { section_code: 'reading', section_name: 'Đọc hiểu', skill_code: 'reading', question_bucket: 'objective', question_count: 10, section_score: 2.5, duration_minutes: 18, question_types: ['CHON_MOT', 'NOI', 'DOC_DOAN_TRAC_NGHIEM'], instructions: 'Đọc hiểu văn bản.' },
                        { section_code: 'writing', section_name: 'Viết', skill_code: 'writing', question_bucket: 'manual', question_count: 1, section_score: 2.5, duration_minutes: 18, question_types: ['DICH_CAU', 'TL_DAI'], instructions: 'Viết đoạn hoặc dịch câu.' }
                    ],
                    jlpt_like: [
                        { section_code: 'moji_goi', section_name: 'Moji/Goi', skill_code: 'vocabulary', question_bucket: 'objective', question_count: 12, section_score: 2.5, duration_minutes: 12, question_types: ['CHON_MOT', 'DUNG_SAI'], instructions: 'Kanji và từ vựng.' },
                        { section_code: 'bunpou', section_name: 'Bunpou', skill_code: 'grammar', question_bucket: 'objective', question_count: 12, section_score: 2.5, duration_minutes: 12, question_types: ['CHON_MOT', 'CHON_TU_DROP', 'KEO_THA_CHU'], instructions: 'Ngữ pháp, điền từ và sắp xếp thứ tự câu.' },
                        { section_code: 'dokkai', section_name: 'Dokkai', skill_code: 'reading', question_bucket: 'objective', question_count: 12, section_score: 2.5, duration_minutes: 18, question_types: ['CHON_MOT', 'NOI', 'DOC_DOAN_TRAC_NGHIEM'], instructions: 'Đọc hiểu.' },
                        { section_code: 'choukai', section_name: 'Choukai', skill_code: 'listening', question_bucket: 'objective', question_count: 8, section_score: 2.5, duration_minutes: 18, question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'], instructions: 'Nghe hiểu.' }
                    ]
                },
                ko: {
                    internal_standard: [
                        { section_code: 'vocabulary_grammar', section_name: 'Từ vựng & Ngữ pháp', skill_code: 'grammar', question_bucket: 'objective', question_count: 12, section_score: 3, duration_minutes: 15, question_types: ['CHON_MOT', 'DUNG_SAI'], instructions: 'Ngữ pháp và từ vựng.' },
                        { section_code: 'reading', section_name: 'Đọc hiểu', skill_code: 'reading', question_bucket: 'objective', question_count: 10, section_score: 3, duration_minutes: 18, question_types: ['CHON_MOT', 'NOI', 'DOC_DOAN_TRAC_NGHIEM'], instructions: 'Đọc hiểu.' },
                        { section_code: 'listening', section_name: 'Nghe hiểu', skill_code: 'listening', question_bucket: 'objective', question_count: 8, section_score: 2, duration_minutes: 12, question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'], instructions: 'Nghe hội thoại.' },
                        { section_code: 'writing', section_name: 'Viết', skill_code: 'writing', question_bucket: 'manual', question_count: 1, section_score: 2, duration_minutes: 15, question_types: ['TL_NGAN', 'TL_DAI'], instructions: 'Viết câu hoặc đoạn ngắn.' }
                    ],
                    topik_like: [
                        { section_code: 'topik_listening', section_name: 'TOPIK - Nghe', skill_code: 'listening', question_bucket: 'objective', question_count: 10, section_score: 2.5, duration_minutes: 15, question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'], instructions: 'Nghe hiểu.' },
                        { section_code: 'topik_writing', section_name: 'TOPIK - Viết', skill_code: 'writing', question_bucket: 'manual', question_count: 2, section_score: 3, duration_minutes: 20, question_types: ['TL_NGAN', 'TL_DAI'], instructions: 'Viết câu ngắn hoặc đoạn văn theo format TOPIK II.' },
                        { section_code: 'topik_reading', section_name: 'TOPIK - Đọc', skill_code: 'reading', question_bucket: 'objective', question_count: 10, section_score: 2.5, duration_minutes: 15, question_types: ['CHON_MOT', 'NOI', 'KEO_THA_CHU', 'DOC_DOAN_TRAC_NGHIEM'], instructions: 'Đọc hiểu và sắp xếp thứ tự câu.' }
                    ]
                },
                zh: {
                    internal_standard: [
                        { section_code: 'hanzi_pinyin', section_name: 'Pinyin / Hanzi', skill_code: 'vocabulary', question_bucket: 'objective', question_count: 10, section_score: 2.5, duration_minutes: 12, question_types: ['CHON_MOT', 'NOI'], instructions: 'Nhận diện âm và chữ Hán.' },
                        { section_code: 'listening', section_name: 'Nghe hiểu', skill_code: 'listening', question_bucket: 'objective', question_count: 10, section_score: 2.5, duration_minutes: 12, question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'], instructions: 'Nghe câu/đoạn ngắn.' },
                        { section_code: 'reading', section_name: 'Đọc hiểu', skill_code: 'reading', question_bucket: 'objective', question_count: 10, section_score: 2.5, duration_minutes: 18, question_types: ['CHON_MOT', 'DUNG_SAI', 'DOC_DOAN_TRAC_NGHIEM'], instructions: 'Đọc hiểu.' },
                        { section_code: 'writing', section_name: 'Viết', skill_code: 'writing', question_bucket: 'manual', question_count: 1, section_score: 2.5, duration_minutes: 18, question_types: ['DICH_CAU', 'TL_DAI'], instructions: 'Viết câu hoặc đoạn ngắn.' }
                    ],
                    hsk_like: [
                        { section_code: 'hsk_listening', section_name: 'HSK - Nghe', skill_code: 'listening', question_bucket: 'objective', question_count: 12, section_score: 3, duration_minutes: 15, question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'], instructions: 'Nghe kiểu HSK-like.' },
                        { section_code: 'hsk_reading', section_name: 'HSK - Đọc', skill_code: 'reading', question_bucket: 'objective', question_count: 12, section_score: 3, duration_minutes: 18, question_types: ['CHON_MOT', 'NOI', 'DUNG_SAI', 'DOC_DOAN_TRAC_NGHIEM'], instructions: 'Đọc kiểu HSK-like.' },
                        { section_code: 'hsk_writing', section_name: 'HSK - Viết', skill_code: 'writing', question_bucket: 'manual', question_count: 2, section_score: 4, duration_minutes: 20, question_types: ['VIET_LAI_CAU', 'TL_NGAN', 'TL_DAI'], instructions: 'Viết kiểu HSK bậc cao.' }
                    ]
                }
            }
        };
        const initialEditMeta = {
            frameworkCode: @json($exam->framework_code ?? ''),
            levelCode: @json($exam->level_code ?? '')
        };
        const editIsRandomPerStudent = @json(($exam->question_generation_mode ?? 'fixed') === 'random_per_student');
        let randomSourceConfigDirty = false;

        function markRandomSourceDirty() {
            randomSourceConfigDirty = true;
            window.__examWizardDirty = true;
            const bar = document.getElementById('randomSourceUnsavedBar');

            if (bar) bar.classList.add('is-visible');
            const saveBtn = document.querySelector('button[onclick="submitRandomSectionStructureBoard()"]');

            if (saveBtn) saveBtn.classList.add('ex-btn-save-highlight');
        }

        function clearRandomSourceDirty() {
            randomSourceConfigDirty = false;
            window.__examWizardDirty = false;
            const bar = document.getElementById('randomSourceUnsavedBar');

            if (bar) bar.classList.remove('is-visible');

            const saveBtn = document.querySelector('button[onclick="submitRandomSectionStructureBoard()"]');

            if (saveBtn) saveBtn.classList.remove('ex-btn-save-highlight');
        }

        const editBankCategories = @json($editBankCategories);
        const editQuestionGroups = @json($editQuestionGroups);
        const editLanguageFrameworkLevelRules = {
            en: {
                toeic_like: ['starter', 'elementary', 'intermediate', 'upper_intermediate', 'advanced']
            },
            ja: {
                jlpt_like: ['n5', 'n4', 'n3', 'n2', 'n1'],
                jft_like: ['jft']
            },
            ko: {
                topik_like: ['topik1', 'topik2']
            },
            zh: {
                hsk_like: ['hsk1', 'hsk2', 'hsk3', 'hsk4', 'hsk5', 'hsk6']
            }
        };
        const editJftFrameworkCode = @json(KiemTraCuoiHocPhanConstants::JFT_FRAMEWORK_CODE);
        const editJftLevelCode = @json(KiemTraCuoiHocPhanConstants::JFT_LEVEL_CODE);
        const editJftExamLabel = @json(KiemTraCuoiHocPhanConstants::JFT_EXAM_LABEL);
        const editJftTotalScore = @json(KiemTraCuoiHocPhanConstants::JFT_TOTAL_SCORE);
        const editJftAudioMaxPlays = @json(KiemTraCuoiHocPhanConstants::JFT_DEFAULT_AUDIO_MAX_PLAYS);
        const editJftSectionTemplate = @json(KiemTraCuoiHocPhanConstants::JFT_SECTION_TEMPLATE);
        const editJftPassRules = @json(KiemTraCuoiHocPhanConstants::JFT_LEVEL_BANDS).slice().reverse().map((band) => ({
            label: 'Mức ' + band.label,
            score: editJftTotalScore,
            min: band.min_points
        }));
        const editJlptPassPoints = {
            jft: @json(KiemTraCuoiHocPhanConstants::JFT_PASS_POINTS),
            n1: 100,
            n2: 90,
            n3: 95,
            n4: 90,
            n5: 80
        };
        const editJlptPassRules = {
            n1: [
                { label: 'Kiến thức ngôn ngữ', score: 60, min: 19 },
                { label: 'Đọc hiểu', score: 60, min: 19 },
                { label: 'Nghe hiểu', score: 60, min: 19 }
            ],
            n2: [
                { label: 'Kiến thức ngôn ngữ', score: 60, min: 19 },
                { label: 'Đọc hiểu', score: 60, min: 19 },
                { label: 'Nghe hiểu', score: 60, min: 19 }
            ],
            n3: [
                { label: 'Kiến thức ngôn ngữ', score: 60, min: 19 },
                { label: 'Đọc hiểu', score: 60, min: 19 },
                { label: 'Nghe hiểu', score: 60, min: 19 }
            ],
            n4: [
                { label: 'Từ vựng, chữ Hán, ngữ pháp và đọc hiểu', score: 120, min: 38 },
                { label: 'Nghe hiểu', score: 60, min: 19 }
            ],
            n5: [
                { label: 'Từ vựng, chữ Hán, ngữ pháp và đọc hiểu', score: 120, min: 38 },
                { label: 'Nghe hiểu', score: 60, min: 19 }
            ]
        };
        const initialEditSections = @json($initialEditSections);
        let editSectionState = Array.isArray(initialEditSections) ? initialEditSections : [];

        function editEscapeHtml(value) {
            return String(value || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function stripHtmlTags(value) {
            const div = document.createElement('div');
            div.innerHTML = String(value || '');
            return div.textContent || div.innerText || '';
        }

        let examNoticeTimer = null;

        function showExamNotice(message, type = 'warning', surface = '') {
            let notice = document.getElementById('examPageNotice');

            if (!notice) {
                notice = document.createElement('div');
                notice.id = 'examPageNotice';
                notice.className = 'ex-page-notice';
                notice.innerHTML = '<i class="fa fa-info-circle"></i><span></span>';
                document.body.appendChild(notice);
            }

            const icon = notice.querySelector('i');
            const text = notice.querySelector('span');
            notice.className = 'ex-page-notice is-visible is-' + type;
            icon.className = 'fa ' + (type === 'error' ? 'fa-exclamation-triangle' : (type === 'success' ? 'fa-check-circle' : 'fa-info-circle'));
            text.textContent = stripHtmlTags(message);

            if (surface) {
                focusWorkSurface(surface);
            }

            window.clearTimeout(examNoticeTimer);
            examNoticeTimer = window.setTimeout(() => {
                notice.classList.remove('is-visible');
            }, 4200);
        }

        function editNormalizeTypes(rawValue) {
            if (Array.isArray(rawValue)) {
                return rawValue.map(item => String(item).trim().toUpperCase()).filter(Boolean);
            }

            return String(rawValue || '')
                .split(/[\n,|]+/)
                .map(item => item.trim().toUpperCase())
                .filter(Boolean);
        }

        function editFormatTypeSummary(rawValue) {
            const values = editNormalizeTypes(rawValue);
            if (values.length === 0) return 'chưa cấu hình';
            return values.map((item) => editQuestionTypeLabels[item] || item).join(', ');
        }

        function editFormatSelectionRuleSummary(section) {
            const rules = section.selection_rules || {};
            const sources = Array.isArray(rules.sources) ? rules.sources : [];

            return sources.reduce((acc, source) => {
                const sourceType = (source?.type || 'category') === 'group' ? 'group' : 'category';
                const inventory = sourceType === 'group'
                    ? getEditQuestionGroupInventory(source.group_id || '', section)
                    : getEditBankCategoryInventory(source.category_id || '', section);

                acc.total += Math.max(0, parseInt(source.count || 0, 10) || 0);
                acc.easy += parseInt(inventory?.easy || 0, 10) || 0;
                acc.medium += parseInt(inventory?.medium || 0, 10) || 0;
                acc.hard += parseInt(inventory?.hard || 0, 10) || 0;

                return acc;
            }, { total: 0, easy: 0, medium: 0, hard: 0 });
        }

        function createEmptySectionInventory() {
            return {
                id: 0,
                ten: '',
                total: 0,
                easy: 0,
                medium: 0,
                hard: 0,
            };
        }

        function getSectionInventorySummary(section, inventory) {
            const baseInventory = inventory || createEmptySectionInventory();
            const allowedTypes = editNormalizeTypes(section?.question_types || []);
            const countsByType = baseInventory.counts_by_type || {};

            if (allowedTypes.length === 0) {
                return {
                    id: baseInventory.id || 0,
                    ten: baseInventory.ten || '',
                    total: Math.max(0, parseInt(baseInventory.total || 0, 10) || 0),
                    easy: Math.max(0, parseInt(baseInventory.easy || 0, 10) || 0),
                    medium: Math.max(0, parseInt(baseInventory.medium || 0, 10) || 0),
                    hard: Math.max(0, parseInt(baseInventory.hard || 0, 10) || 0),
                };
            }

            return allowedTypes.reduce((summary, type) => {
                const normalizedType = String(type || '').trim().toUpperCase();
                const typeStats = countsByType[normalizedType] || {};

                summary.total += Math.max(0, parseInt(typeStats.total || 0, 10) || 0);
                summary.easy += Math.max(0, parseInt(typeStats.easy || 0, 10) || 0);
                summary.medium += Math.max(0, parseInt(typeStats.medium || 0, 10) || 0);
                summary.hard += Math.max(0, parseInt(typeStats.hard || 0, 10) || 0);

                return summary;
            }, {
                id: baseInventory.id || 0,
                ten: baseInventory.ten || '',
                total: 0,
                easy: 0,
                medium: 0,
                hard: 0,
            });
        }

        function getEditBankCategoryInventory(categoryId, section = null) {
            const normalized = String(categoryId || '').trim();
            const inventory = editBankCategories.find((item) => String(item.id) === normalized) || createEmptySectionInventory();

            return getSectionInventorySummary(section, inventory);
        }

        function getEditQuestionGroupInventory(groupId, section = null) {
            const normalized = String(groupId || '').trim();
            const inventory = editQuestionGroups.find((item) => String(item.id) === normalized) || createEmptySectionInventory();

            return getSectionInventorySummary(section, inventory);
        }

        function normalizeDifficultyQuotaValue(rawQuota) {
            return {
                easy: Math.max(0, parseInt(rawQuota?.de || 0, 10) || 0),
                medium: Math.max(0, parseInt(rawQuota?.trung_binh || 0, 10) || 0),
                hard: Math.max(0, parseInt(rawQuota?.kho || 0, 10) || 0),
            };
        }

        function hasDifficultyProfileValues(profile) {
            return (Math.max(0, parseInt(profile?.de || 0, 10) || 0)
                + Math.max(0, parseInt(profile?.trung_binh || 0, 10) || 0)
                + Math.max(0, parseInt(profile?.kho || 0, 10) || 0)) > 0;
        }

        function getCurrentExamDifficultyProfile() {
            const form = document.querySelector('#settings_form form');
            const fallbackProfile = {
                de: categoryDifficultyProfile.easy,
                trung_binh: categoryDifficultyProfile.medium,
                kho: categoryDifficultyProfile.hard,
            };

            if (!form) {
                return fallbackProfile;
            }

            const easyInput = form.querySelector('input[name="pct_easy"]');
            const mediumInput = form.querySelector('input[name="pct_medium"]');
            const hardInput = form.querySelector('input[name="pct_hard"]');

            return {
                de: Math.max(0, parseInt(easyInput?.value || fallbackProfile.de || 0, 10) || 0),
                trung_binh: Math.max(0, parseInt(mediumInput?.value || fallbackProfile.trung_binh || 0, 10) || 0),
                kho: Math.max(0, parseInt(hardInput?.value || fallbackProfile.kho || 0, 10) || 0),
            };
        }

        function resolveDifficultyProfileForAutoSplit(section = null) {
            const examProfile = getCurrentExamDifficultyProfile();
            if (hasDifficultyProfileValues(examProfile)) {
                return examProfile;
            }

            const rules = section?.selection_rules || {};
            if (hasDifficultyProfileValues(rules.difficulty_ratio || {})) {
                return {
                    de: Math.max(0, parseInt(rules.difficulty_ratio.de || 0, 10) || 0),
                    trung_binh: Math.max(0, parseInt(rules.difficulty_ratio.trung_binh || 0, 10) || 0),
                    kho: Math.max(0, parseInt(rules.difficulty_ratio.kho || 0, 10) || 0),
                };
            }

            const sectionQuota = normalizeSectionDifficultyQuota(section || {});
            if ((sectionQuota.easy + sectionQuota.medium + sectionQuota.hard) > 0) {
                return {
                    de: sectionQuota.easy,
                    trung_binh: sectionQuota.medium,
                    kho: sectionQuota.hard,
                };
            }

            return examProfile;
        }

        function normalizeSectionDifficultyQuota(section) {
            const rules = section.selection_rules || {};
            const sources = Array.isArray(rules.sources) ? rules.sources : [];
            const sourceQuota = sources.reduce((acc, source) => {
                const quota = normalizeDifficultyQuotaValue(source?.difficulty_quota || {});
                acc.easy += quota.easy;
                acc.medium += quota.medium;
                acc.hard += quota.hard;

                return acc;
            }, { easy: 0, medium: 0, hard: 0 });
            const hasSourceQuota = sourceQuota.easy > 0 || sourceQuota.medium > 0 || sourceQuota.hard > 0;
            const quota = hasSourceQuota ? sourceQuota : normalizeDifficultyQuotaValue(rules.difficulty_quota || {});
            const sourceTotal = Array.isArray(rules.sources)
                ? rules.sources.reduce((sum, source) => sum + (Math.max(0, parseInt(source.count || 0, 10) || 0)), 0)
                : 0;

            let easy = quota.easy;
            let medium = quota.medium;
            let hard = quota.hard;
            const allocated = easy + medium + hard;

            if (sourceTotal > 0 && allocated !== sourceTotal) {
                const fallbackMedium = Math.max(0, sourceTotal - easy - hard);
                medium = fallbackMedium;
            }

            return {
                easy,
                medium,
                hard,
            };
        }

        function normalizeSourceDifficultyQuota(section, sourceIndex) {
            const rules = section.selection_rules || {};
            const sources = Array.isArray(rules.sources) ? rules.sources : [];
            const source = sources[sourceIndex] || {};
            const requestedTotal = Math.max(0, parseInt(source.requested_total || source.count || 0, 10) || 0);
            const ownQuota = normalizeDifficultyQuotaValue(source.difficulty_quota || {});
            const ownAllocated = ownQuota.easy + ownQuota.medium + ownQuota.hard;

            if (requestedTotal <= 0) {
                return { easy: 0, medium: 0, hard: 0 };
            }

            if (ownAllocated === requestedTotal) {
                return ownQuota;
            }

            const profile = resolveDifficultyProfileForAutoSplit(section);
            const distributed = splitCountsByDifficultyProfile(requestedTotal, profile);

            return {
                easy: distributed.easy,
                medium: distributed.medium,
                hard: distributed.hard,
            };
        }

        function syncSectionQuotaFromSources(sectionIndex) {
            if (!editSectionState[sectionIndex]) return;

            const rules = editSectionState[sectionIndex].selection_rules || {};
            rules.sources = Array.isArray(rules.sources) ? rules.sources : [];
            const totals = rules.sources.reduce((acc, source) => {
                const quota = normalizeDifficultyQuotaValue(source?.difficulty_quota || {});
                acc.easy += quota.easy;
                acc.medium += quota.medium;
                acc.hard += quota.hard;

                return acc;
            }, { easy: 0, medium: 0, hard: 0 });

            rules.difficulty_quota = {
                de: totals.easy,
                trung_binh: totals.medium,
                kho: totals.hard,
            };
            const examProfile = getCurrentExamDifficultyProfile();

            if (hasDifficultyProfileValues(examProfile)) {
                rules.difficulty_ratio = examProfile;
            } else if (!hasDifficultyProfileValues(rules.difficulty_ratio || {})) {
                rules.difficulty_ratio = {
                    de: totals.easy,
                    trung_binh: totals.medium,
                    kho: totals.hard,
                };
            }
            editSectionState[sectionIndex].selection_rules = rules;
        }

        function validateRandomSectionConfig(section) {
            const rules = section.selection_rules || {};
            const sources = Array.isArray(rules.sources) ? rules.sources : [];
            const quota = normalizeSectionDifficultyQuota(section);
            const sectionLimit = Math.max(0, parseInt(section.question_count || 0, 10) || 0);
            const sourceTotal = sources.reduce((sum, source) => sum + (Math.max(0, parseInt(source.count || 0, 10) || 0)), 0);
            const quotaTotal = quota.easy + quota.medium + quota.hard;
            const issues = [];

            if (sectionLimit > 0 && sourceTotal > sectionLimit) {
                issues.push(`Tổng số câu từ nguồn (${sourceTotal}) vượt số câu của phần thi (${sectionLimit}).`);
            }

            if (sources.length > 0 && quotaTotal !== sourceTotal) {
                issues.push(`Tổng Dễ/TB/Khó (${quotaTotal}) phải bằng tổng nguồn (${sourceTotal}).`);
            }

            if (Array.isArray(section.mondais) && section.mondais.length > 0) {
                section.mondais.forEach((mondai) => {
                    const mondaiId = Math.max(0, parseInt(mondai?.id || 0, 10) || 0);
                    const mondaiLimit = Math.max(0, parseInt(mondai?.question_count || 0, 10) || 0);
                    const mondaiTotal = sources.reduce((sum, source) => {
                        const sourceMondaiId = Math.max(0, parseInt(source?.mondai_id || 0, 10) || 0);

                        if (sourceMondaiId !== mondaiId) {
                            return sum;
                        }

                        return sum + Math.max(0, parseInt(source?.requested_total || source?.count || 0, 10) || 0);
                    }, 0);

                    if (mondaiLimit > 0 && mondaiTotal > mondaiLimit) {
                        issues.push(`${mondai?.mondai_name || 'Mondai'} đang lấy ${mondaiTotal}/${mondaiLimit} câu, vượt cấu hình Mondai.`);
                    }
                });
            }

            sources.forEach((source, sourceIndex) => {
                const sourceType = (source?.type || 'category') === 'group' ? 'group' : 'category';
                const inventory = sourceType === 'group'
                    ? getEditQuestionGroupInventory(source.group_id || '', section)
                    : getEditBankCategoryInventory(source.category_id || '', section);
                const sourceCount = Math.max(0, parseInt(source.count || 0, 10) || 0);
                const sourceQuota = normalizeSourceDifficultyQuota(section, sourceIndex);
                const sourceQuotaTotal = sourceQuota.easy + sourceQuota.medium + sourceQuota.hard;
                const inventoryName = inventory.ten || (sourceType === 'group' ? (source.group_name || source.group_id) : (source.category_id || ''));
                const sourceLabel = sourceType === 'group' ? 'nhóm câu' : 'danh mục';

                if ((sourceType === 'group' ? source.group_id : source.category_id) && sourceCount > (inventory.total || 0)) {
                    issues.push(`${sourceType === 'group' ? 'Nhóm câu' : 'Danh mục'} ${inventoryName} chỉ còn ${inventory.total || 0} câu phù hợp.`);
                }

                if ((sourceType === 'group' ? source.group_id : source.category_id) && sourceQuotaTotal !== sourceCount) {
                    issues.push(`Tổng Dễ/TB/Khó của ${sourceLabel} ${inventoryName} phải bằng ${sourceCount}.`);
                }

                if ((sourceType === 'group' ? source.group_id : source.category_id) && sourceQuota.easy > (inventory.easy || 0)) {
                    issues.push(`Số câu dễ vượt tồn kho của ${sourceLabel} ${inventoryName}.`);
                }

                if ((sourceType === 'group' ? source.group_id : source.category_id) && sourceQuota.medium > (inventory.medium || 0)) {
                    issues.push(`Số câu trung bình vượt tồn kho của ${sourceLabel} ${inventoryName}.`);
                }

                if ((sourceType === 'group' ? source.group_id : source.category_id) && sourceQuota.hard > (inventory.hard || 0)) {
                    issues.push(`Số câu khó vượt tồn kho của ${sourceLabel} ${inventoryName}.`);
                }
            });

            return { ok: issues.length === 0, issues, sourceTotal, sectionLimit, quota };
        }

        function buildRandomSectionSourceRow(actualIndex, sourceIndex, source, quota) {
            const section = editSectionState[actualIndex] || {};
            const sourceType = (source?.type || 'category') === 'group' ? 'group' : 'category';
            const inventory = sourceType === 'group'
                ? getEditQuestionGroupInventory(source.group_id || '', section)
                : getEditBankCategoryInventory(source.category_id || '', section);
            const sourceCount = Math.max(0, parseInt(source.count || 0, 10) || 0);
            const sourceQuota = normalizeSourceDifficultyQuota(section, sourceIndex);
            const hasSource = sourceType === 'group' ? !!source.group_id : !!source.category_id;
            const totalInvalid = hasSource && sourceCount > (inventory.total || 0);
            const easyInvalid = hasSource && sourceQuota.easy > (inventory.easy || 0);
            const mediumInvalid = hasSource && sourceQuota.medium > (inventory.medium || 0);
            const hardInvalid = hasSource && sourceQuota.hard > (inventory.hard || 0);
            const sourceOptions = sourceType === 'group'
                ? editQuestionGroups.map((group) => `
                    <option value="${group.id}" ${String(source.group_id || '') === String(group.id) ? 'selected' : ''}>${editEscapeHtml(group.ten)} (${getEditQuestionGroupInventory(group.id, section).total} câu)</option>
                `).join('')
                : editBankCategories.map((category) => `
                    <option value="${category.id}" ${String(source.category_id || '') === String(category.id) ? 'selected' : ''}>${editEscapeHtml(category.ten)} (${getEditBankCategoryInventory(category.id, section).total} câu)</option>
                `).join('');
            const sourceLabel = sourceType === 'group' ? 'Nhóm câu' : 'Danh mục';
            const sourceHelpText = sourceType === 'group'
                ? 'Nhóm câu này quyết định số câu hiện có theo từng mức độ khó và loại câu của phần thi.'
                : 'Danh mục này quyết định số câu hiện có theo từng mức độ khó và loại câu của phần thi.';
            const sourceField = sourceType === 'group' ? 'group_id' : 'category_id';

            return `
                <div style="padding:12px 14px;border-radius:14px;background:#f8fbff;border:1px solid #dbeafe;margin-top:10px">
                    <div style="display:grid;grid-template-columns:minmax(220px,1.15fr) minmax(140px,.75fr) minmax(140px,.75fr) minmax(160px,.8fr) minmax(140px,.75fr) 48px;gap:12px;align-items:start">
                        <div>
                            <label style="display:block;font-size:11px;font-weight:700;color:#64748b;margin-bottom:6px">1. ${sourceLabel}</label>
                            <select class="form-control" style="border-radius:10px" onchange="updateEditSelectionSourceField(${actualIndex}, ${sourceIndex}, '${sourceField}', this.value)">
                                <option value="">-- Chọn ${sourceLabel.toLowerCase()} --</option>
                                ${sourceOptions}
                            </select>
                            <div style="font-size:11px;color:#94a3b8;margin-top:6px">${sourceHelpText}</div>
                        </div>
                        <div>
                            <label style="display:block;font-size:11px;font-weight:700;color:#64748b;margin-bottom:6px">2. Tổng số câu muốn lấy</label>
                            <input type="number" min="0" class="form-control" style="border-radius:10px;${totalInvalid ? 'border-color:#dc2626;box-shadow:0 0 0 3px rgba(220,38,38,.12);' : ''}" value="${sourceCount}" oninput="queueEditSelectionSourceFieldUpdate(${actualIndex}, ${sourceIndex}, 'count', this.value)" onchange="updateEditSelectionSourceField(${actualIndex}, ${sourceIndex}, 'count', this.value)">
                            <div style="font-size:11px;color:${totalInvalid ? '#dc2626' : '#2563eb'};font-weight:700;margin-top:6px">${sourceCount}/${inventory.total || 0} câu phù hợp đang có</div>
                        </div>
                        <div>
                            <label style="display:block;font-size:11px;font-weight:700;color:#16a34a;margin-bottom:6px">3. Câu dễ</label>
                            <input type="number" min="0" class="form-control" style="border-radius:10px;${easyInvalid ? 'border-color:#dc2626;box-shadow:0 0 0 3px rgba(220,38,38,.12);' : ''}" value="${sourceQuota.easy}" onchange="updateEditSelectionDifficultyQuota(${actualIndex}, ${sourceIndex}, 'de', this.value)">
                            <div style="font-size:11px;color:${easyInvalid ? '#dc2626' : '#16a34a'};font-weight:700;margin-top:6px">${sourceQuota.easy}/${inventory.easy || 0} câu dễ đang có</div>
                        </div>
                        <div>
                            <label style="display:block;font-size:11px;font-weight:700;color:#d97706;margin-bottom:6px">4. Câu trung bình</label>
                            <input type="number" min="0" class="form-control" style="border-radius:10px;${mediumInvalid ? 'border-color:#dc2626;box-shadow:0 0 0 3px rgba(220,38,38,.12);' : ''}" value="${sourceQuota.medium}" onchange="updateEditSelectionDifficultyQuota(${actualIndex}, ${sourceIndex}, 'trung_binh', this.value)">
                            <div style="font-size:11px;color:${mediumInvalid ? '#dc2626' : '#d97706'};font-weight:700;margin-top:6px">${sourceQuota.medium}/${inventory.medium || 0} câu trung bình đang có</div>
                        </div>
                        <div>
                            <label style="display:block;font-size:11px;font-weight:700;color:#e11d48;margin-bottom:6px">5. Câu khó</label>
                            <input type="number" min="0" class="form-control" style="border-radius:10px;${hardInvalid ? 'border-color:#dc2626;box-shadow:0 0 0 3px rgba(220,38,38,.12);' : ''}" value="${sourceQuota.hard}" onchange="updateEditSelectionDifficultyQuota(${actualIndex}, ${sourceIndex}, 'kho', this.value)">
                            <div style="font-size:11px;color:${hardInvalid ? '#dc2626' : '#e11d48'};font-weight:700;margin-top:6px">${sourceQuota.hard}/${inventory.hard || 0} câu khó đang có</div>
                        </div>
                        <button type="button" class="btn btn-danger btn-xs" style="border-radius:10px;height:40px;margin-top:18px" onclick="removeEditSelectionSource(${actualIndex}, ${sourceIndex})"><i class="fa fa-times"></i></button>
                    </div>
                    <div style="font-size:11px;color:#94a3b8;margin-top:10px"><i class="fa fa-info-circle"></i> Gợi ý: chọn danh mục, nhập tổng số câu cần lấy, sau đó chia theo Dễ / Trung bình / Khó cho phù hợp với số câu hiện có của phần thi này.</div>
                </div>
            `;
        }

        function getRandomSectionSourcesWithIndex(section) {
            const rules = section.selection_rules || {};
            const sources = Array.isArray(rules.sources) ? rules.sources : [];

            return sources.map((source, sourceIndex) => ({ source, sourceIndex }));
        }

        function getRandomSourceTotal(source) {
            return Math.max(0, parseInt(source?.requested_total || source?.count || 0, 10) || 0);
        }

        function buildRandomMondaiSourceCard(actualIndex, section, mondai, sourceEntries) {
            const mondaiId = Math.max(0, parseInt(mondai?.id || 0, 10) || 0);
            const mondaiName = String(mondai?.mondai_name || 'Mondai').trim();
            const mondaiLimit = Math.max(0, parseInt(mondai?.question_count || 0, 10) || 0);
            const mondaiTotal = sourceEntries.reduce((sum, entry) => sum + getRandomSourceTotal(entry.source), 0);
            const isOverLimit = mondaiLimit > 0 && mondaiTotal > mondaiLimit;
            const isExact = mondaiLimit > 0 && mondaiTotal === mondaiLimit;
            const totalColor = isOverLimit ? '#b91c1c' : (isExact ? '#047857' : '#d97706');
            const totalBg = isOverLimit ? '#fef2f2' : (isExact ? '#ecfdf5' : '#fffbeb');
            const sourceRows = sourceEntries
                .map(({ source, sourceIndex }) => buildRandomSectionSourceRow(actualIndex, sourceIndex, source))
                .join('');

            return `
                <div style="margin-top:14px;border:1px solid ${isOverLimit ? '#fecaca' : '#dbeafe'};border-radius:16px;background:#f8fbff;padding:14px">
                    <div style="display:flex;justify-content:space-between;gap:12px;align-items:flex-start;flex-wrap:wrap">
                        <div>
                            <div style="display:inline-flex;align-items:center;gap:8px;padding:7px 11px;border-radius:999px;background:#eef2ff;color:#3730a3;font-size:12px;font-weight:900">
                                <i class="fa fa-bookmark"></i> ${editEscapeHtml(mondaiName)}
                            </div>
                            <div style="font-size:11px;color:#64748b;margin-top:7px">
                                ${mondaiLimit > 0 ? `Mondai này cần ${mondaiLimit} câu. Chọn danh mục/nhóm riêng cho đúng nguồn của Mondai.` : 'Chọn danh mục/nhóm riêng cho Mondai này.'}
                            </div>
                        </div>
                        <div style="padding:7px 11px;border-radius:999px;background:${totalBg};color:${totalColor};font-size:12px;font-weight:900">
                            Tổng nguồn Mondai: ${mondaiTotal}${mondaiLimit > 0 ? ` / ${mondaiLimit}` : ''} câu
                        </div>
                    </div>

                    ${sourceRows || `<div style="margin-top:12px;padding:12px 14px;border-radius:14px;background:#fff7ed;border:1px dashed #fdba74;font-size:12px;color:#9a3412">Mondai này chưa chọn danh mục nguồn câu hỏi.</div>`}

                    <div style="display:flex;justify-content:flex-end;margin-top:12px">
                        <button type="button" class="ex-btn ex-btn-soft" style="border-color:#bfd7ff;background:#fff;color:#2563eb;font-weight:700" onclick="addEditSelectionSource(${actualIndex}, ${mondaiId})">
                            <i class="fa fa-plus"></i> Thêm danh mục cho Mondai này
                        </button>
                    </div>
                </div>
            `;
        }

        function buildRandomSectionSourcesBody(actualIndex, section) {
            const sourceEntries = getRandomSectionSourcesWithIndex(section);
            const mondais = Array.isArray(section.mondais) ? section.mondais : [];

            if (mondais.length === 0) {
                const sourceRows = sourceEntries
                    .map(({ source, sourceIndex }) => buildRandomSectionSourceRow(actualIndex, sourceIndex, source))
                    .join('');

                return `
                    <div style="margin-top:14px">
                        ${sourceRows || `<div style="padding:12px 14px;border-radius:14px;background:#fff7ed;border:1px dashed #fdba74;font-size:12px;color:#9a3412">Phần thi này chưa có nguồn câu hỏi.</div>`}
                    </div>
                    <div style="display:flex;justify-content:space-between;gap:12px;align-items:center;flex-wrap:wrap;margin-top:14px">
                        <button type="button" class="ex-btn ex-btn-soft" style="border-color:#bfd7ff;background:#fff;color:#2563eb;font-weight:700" onclick="addEditSelectionSource(${actualIndex})">
                            <i class="fa fa-plus"></i> Thêm danh mục
                        </button>
                    </div>
                `;
            }

            const cards = mondais.map((mondai) => {
                const mondaiId = Math.max(0, parseInt(mondai?.id || 0, 10) || 0);
                const entries = sourceEntries.filter(({ source }) => Math.max(0, parseInt(source?.mondai_id || 0, 10) || 0) === mondaiId);

                return buildRandomMondaiSourceCard(actualIndex, section, mondai, entries);
            }).join('');
            const unassignedEntries = sourceEntries.filter(({ source }) => Math.max(0, parseInt(source?.mondai_id || 0, 10) || 0) <= 0);
            const unassignedRows = unassignedEntries
                .map(({ source, sourceIndex }) => buildRandomSectionSourceRow(actualIndex, sourceIndex, source))
                .join('');
            const unassignedBlock = unassignedRows
                ? `<div style="margin-top:14px;padding:14px;border-radius:16px;background:#fff7ed;border:1px dashed #fdba74">
                    <div style="font-size:12px;font-weight:900;color:#9a3412"><i class="fa fa-exclamation-triangle"></i> Nguồn cũ chưa gắn Mondai</div>
                    <div style="font-size:11px;color:#9a3412;margin-top:5px">Các dòng này là cấu hình nguồn cũ của phần thi. Hãy thêm nguồn cho từng Mondai; hệ thống sẽ thay thế nguồn cũ khi lưu.</div>
                    ${unassignedRows}
                </div>`
                : '';

            return `${cards}${unassignedBlock}`;
        }

        function renderRandomSectionStructureBoard() {
            const board = document.getElementById('randomSectionStructureBoard');

            if (!board || !editIsRandomPerStudent) {
                return;
            }

            const randomSections = editSectionState.filter((section) => String(section?.section_code || '').trim() !== '');
            let hasAnyError = false;

            board.innerHTML = randomSections.map((section) => {
                const actualIndex = editSectionState.findIndex((item) => String(item.section_code || '') === String(section.section_code || ''));
                const rules = section.selection_rules || {};
                const sources = Array.isArray(rules.sources) ? rules.sources : [];
                const quota = normalizeSectionDifficultyQuota(section);
                const validation = validateRandomSectionConfig(section);
                const sourcesBody = buildRandomSectionSourcesBody(actualIndex, section);
                const isManualSection = (section?.question_bucket || 'objective') === 'manual';
                const bucketBadgeBg = isManualSection ? '#fff7ed' : '#eef4ff';
                const bucketBadgeColor = isManualSection ? '#c2410c' : '#1d4ed8';
                const bucketBadgeText = isManualSection ? 'TỰ LUẬN / CHẤM TAY' : 'TRẮC NGHIỆM / TỰ ĐỘNG';

                if (!validation.ok) {
                    hasAnyError = true;
                }

                return `
                    <div style="border:1px solid ${validation.ok ? '#bfdbfe' : '#fecaca'};border-radius:18px;padding:16px;background:#fff;box-shadow:0 10px 24px rgba(37,99,235,.06);margin-bottom:14px">
                        <div style="display:flex;justify-content:space-between;gap:14px;align-items:flex-start;flex-wrap:wrap">
                            <div>
                                <div style="font-size:14px;font-weight:800;color:#0f172a">${editEscapeHtml(section.section_name || section.section_code || 'Phần thi')}</div>
                                <div style="font-size:11px;color:#64748b;margin-top:4px">${editEscapeHtml(section.section_code || '')} · ${editEscapeHtml(section.question_count || 0)} câu</div>
                                <div style="font-size:12px;color:#64748b;margin-top:6px;line-height:1.5">${editEscapeHtml(editFormatTypeSummary(section.question_types || []))}</div>
                            </div>
                            <button type="button" class="ex-btn" style="min-width:unset;padding:8px 14px;border-color:#cbd5e1;background:#fff;color:#475569;font-weight:700" onclick="openSectionConfigEditor('${String(section.section_code || '').replace(/'/g, "\\'")}')">
                            <i class="fa fa-pencil"></i> Sửa phần thi
                            </button>
                        </div>

                        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:14px">
                            <span class="qp-type-badge" style="background:${bucketBadgeBg};color:${bucketBadgeColor};font-weight:800">${bucketBadgeText}</span>
                            <span class="qp-type-badge" style="background:${validation.sourceTotal > validation.sectionLimit && validation.sectionLimit > 0 ? '#fef2f2' : '#ecfdf5'};color:${validation.sourceTotal > validation.sectionLimit && validation.sectionLimit > 0 ? '#b91c1c' : '#047857'};font-weight:800">TỔNG NGUỒN: ${validation.sourceTotal}${validation.sectionLimit > 0 ? ` / ${validation.sectionLimit}` : ''}</span>
                        </div>

                        ${!validation.ok ? `
                            <div style="margin-top:12px;padding:12px 14px;border-radius:12px;background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;font-size:12px">
                                ${validation.issues.map((issue) => `<div style="margin-top:4px"><i class="fa fa-exclamation-triangle"></i> ${editEscapeHtml(issue)}</div>`).join('')}
                            </div>
                        ` : ''}

                        ${sourcesBody}
                    </div>
                `;
            }).join('');

            if (!board.innerHTML.trim()) {
                board.innerHTML = '<div style="padding:14px;border-radius:14px;background:#fff7ed;border:1px dashed #fdba74;font-size:12px;color:#9a3412">Chưa có phần thi nào để cấu hình nguồn ngẫu nhiên.</div>';
            }

            const saveButton = document.querySelector('button[onclick="submitRandomSectionStructureBoard()"]');
            if (saveButton) {
                saveButton.style.opacity = hasAnyError ? '0.85' : '1';
                saveButton.style.cursor = '';
                saveButton.title = hasAnyError ? 'Còn lỗi cấu hình. Bấm để xem chi tiết lỗi.' : '';
            }

            syncRandomExamProgressUI();
        }

        function getEditQuestionTypeChoicesForBucket(bucket) {
            return editQuestionTypeChoices.filter((choice) => choice.bucket === (bucket || 'objective'));
        }

        function sanitizeEditQuestionTypesForBucket(bucket, rawTypes) {
            const allowedValues = getEditQuestionTypeChoicesForBucket(bucket).map((choice) => choice.value);
            const filtered = editNormalizeTypes(rawTypes).filter((type) => allowedValues.includes(type));

            if (filtered.length > 0) {
                return filtered;
            }

            return [...(editDefaultTypesByBucket[bucket] || editDefaultTypesByBucket.objective)];
        }

        function renderEditTypePicker(index, selectedTypes) {
            const bucket = editSectionState[index]?.question_bucket || 'objective';
            const selected = sanitizeEditQuestionTypesForBucket(bucket, selectedTypes);
            return getEditQuestionTypeChoicesForBucket(bucket).map((choice) => `
                <label class="ex-type-chip ${selected.includes(choice.value) ? 'is-active' : ''}">
                    <input type="checkbox" ${selected.includes(choice.value) ? 'checked' : ''} onchange="toggleEditSectionQuestionType(${index}, '${choice.value}', this.checked)">
                    <span>
                        <span class="ex-type-chip-title">${editEscapeHtml(choice.label)}</span>
                    </span>
                </label>
            `).join('');
        }

        function editSetSelectOptions(selectEl, options, selectedValue, placeholder) {
            if (!selectEl) return;
            const currentValue = selectedValue || '';
            selectEl.innerHTML = '';

            const emptyOpt = document.createElement('option');
            emptyOpt.value = '';
            emptyOpt.textContent = placeholder || '-- Chọn --';
            selectEl.appendChild(emptyOpt);

            options.forEach((option) => {
                const opt = document.createElement('option');
                opt.value = option.value;
                opt.textContent = option.label;
                selectEl.appendChild(opt);
            });

            if (currentValue && options.some(option => option.value === currentValue)) {
                selectEl.value = currentValue;
            } else if (options.length > 0) {
                selectEl.value = options[0].value;
            }
        }

        function getEditSettingsElements() {
            const form = document.querySelector('#settings_form form');
            if (!form) return null;

            return {
                form,
                examMode: document.getElementById('edit_exam_mode'),
                structureMode: document.getElementById('edit_structure_mode'),
                examKind: document.getElementById('edit_exam_kind'),
                audienceMode: document.getElementById('edit_audience_mode'),
                audienceModeHidden: document.getElementById('edit_audience_mode_hidden'),
                audienceModeHint: document.getElementById('edit_audience_mode_hint'),
                maxAttempts: document.getElementById('edit_max_attempts'),
                maxAttemptsHint: document.getElementById('edit_max_attempts_hint'),
                languageBlock: document.getElementById('edit_language_block'),
                languageCode: document.getElementById('edit_language_code'),
                frameworkCode: document.getElementById('edit_framework_code'),
                levelCode: document.getElementById('edit_level_code'),
                examType: document.getElementById('edit_exam_type'),
                mcCount: form.querySelector('[name="mc_count"]'),
                essayCount: form.querySelector('[name="essay_count"]'),
                mcScore: form.querySelector('[name="multiple_choice_score"]'),
                essayScore: form.querySelector('[name="essay_score"]'),
                totalScore: form.querySelector('[name="total_score"]'),
                duration: form.querySelector('[name="duration_minutes"]'),
                passPoints: form.querySelector('[name="pass_points"]'),
                hiddenSections: document.getElementById('edit_sections_json'),
                sectionList: document.getElementById('edit_section_list'),
                sectionEmpty: document.getElementById('edit_section_empty'),
                structureBadges: document.getElementById('edit_structure_badges'),
                sectionScoreSummary: document.getElementById('edit_section_score_summary'),
                passThresholdPreview: document.getElementById('edit_pass_threshold_preview'),
                sectionThresholdPreview: document.getElementById('edit_section_threshold_preview'),
                jlptPassRulesPreview: document.getElementById('edit_jlpt_pass_rules_preview'),
                examTypeLockNote: document.getElementById('edit_examTypeLockNote'),
            };
        }

        function isEditLanguageExamStandardStructure() {
            const els = getEditSettingsElements();
            if (!els) return false;
            return els.examMode.value === 'language_exam'
                && els.frameworkCode.value
                && els.frameworkCode.value !== 'custom';
        }

        function updateEditFormLocks() {
            const els = getEditSettingsElements();
            if (!els) return;

            const hasSections = editSectionState.length > 0;
            const examType = els.examType.value;
            const isMultipleChoice = examType === 'multiple_choice';
            const isEssay = examType === 'essay';

            els.examMode.disabled = hasSections;
            els.structureMode.disabled = hasSections;
            els.languageCode.disabled = hasSections;
            els.frameworkCode.disabled = hasSections;
            els.levelCode.disabled = hasSections;

            const isStandardLanguage = isEditLanguageExamStandardStructure();
            els.examType.disabled = hasSections || isStandardLanguage;

            if (els.examTypeLockNote) {
                els.examTypeLockNote.style.display = isStandardLanguage ? 'flex' : 'none';
            }

            els.mcCount.readOnly = hasSections || isEssay;
            els.essayCount.readOnly = hasSections || isMultipleChoice;
            els.mcScore.readOnly = hasSections || isEssay;
            els.essayScore.readOnly = hasSections || isMultipleChoice;
            els.totalScore.readOnly = hasSections;
            if (els.duration) els.duration.readOnly = hasSections && document.getElementById('edit_jft_timing_mode')?.value !== 'whole_exam';

            [els.examMode, els.structureMode, els.examType, els.languageCode, els.frameworkCode, els.levelCode].forEach(el => {
                if (el) {
                    el.style.setProperty('background-color', el.disabled ? '#f1f5f9' : '', 'important');
                    el.style.setProperty('cursor', el.disabled ? 'not-allowed' : '', 'important');
                }
            });
            [els.mcCount, els.essayCount, els.mcScore, els.essayScore, els.totalScore, els.duration].forEach(el => {
                if (el) {
                    el.style.setProperty('background-color', el.readOnly ? '#f1f5f9' : '', 'important');
                    el.style.setProperty('cursor', el.readOnly ? 'not-allowed' : '', 'important');
                }
            });

            if (!hasSections) {
                if (isMultipleChoice) {
                    if (els.essayCount) els.essayCount.value = 0;
                    if (els.essayScore) els.essayScore.value = 0;
                } else if (isEssay) {
                    if (els.mcCount) els.mcCount.value = 0;
                    if (els.mcScore) els.mcScore.value = 0;
                }
            }
        }

        function syncEditAudienceModeByExamKind() {
            const els = getEditSettingsElements();
            if (!els || !els.examKind || !els.audienceMode) return;

            const isMockTest = els.examKind.value === 'mock_test';
            const guestOption = els.audienceMode.querySelector('option[value="guest_allowed"]');

            if (guestOption) {
                guestOption.disabled = !isMockTest;
            }

            if (!isMockTest) {
                els.audienceMode.value = 'student_only';
            }

            els.audienceMode.disabled = !isMockTest;

            if (els.audienceModeHidden) {
                els.audienceModeHidden.value = els.audienceMode.value || 'student_only';
                els.audienceModeHidden.disabled = isMockTest;
            }

            els.audienceMode.style.setProperty('background-color', isMockTest ? '' : '#f1f5f9', 'important');
            els.audienceMode.style.setProperty('cursor', isMockTest ? '' : 'not-allowed', 'important');

            if (els.audienceModeHint) {
                els.audienceModeHint.textContent = isMockTest
                    ? 'Thi thử có thể mở cho khách hoặc chỉ học viên đã đăng ký.'
                    : 'Kiểm tra và thực hành chỉ dành cho học viên đã đăng ký.';
            }

            if (els.maxAttempts) {
                if (isMockTest) {
                    els.maxAttempts.value = 0;
                } else if ((parseInt(els.maxAttempts.value, 10) || 0) <= 0) {
                    els.maxAttempts.value = 1;
                }

                els.maxAttempts.readOnly = isMockTest;
                els.maxAttempts.style.setProperty('background-color', isMockTest ? '#f1f5f9' : '', 'important');
                els.maxAttempts.style.setProperty('cursor', isMockTest ? 'not-allowed' : '', 'important');
            }

            if (els.maxAttemptsHint) {
                els.maxAttemptsHint.textContent = isMockTest
                    ? 'Thi thử - test kiến thức luôn không giới hạn lượt thi.'
                    : 'Áp dụng cho đề giới hạn số lần làm.';
            }
        }

        function syncEditLanguageMetaUI() {
            const els = getEditSettingsElements();
            if (!els) return;

            const mode = els.examMode.value;
            const language = els.languageCode.value;
            const currentFramework = els.frameworkCode.dataset.current || els.frameworkCode.value || initialEditMeta.frameworkCode || '';
            const currentLevel = els.levelCode.dataset.current || els.levelCode.value || initialEditMeta.levelCode || '';
            els.languageBlock.style.display = mode === 'language_exam' ? '' : 'none';

            const frameworkOptions = mode === 'language_exam'
                ? (editFrameworks.language_exam[language] || [])
                : (editFrameworks[mode] || []);
            editSetSelectOptions(els.frameworkCode, frameworkOptions, currentFramework, '-- Chọn khung đề --');
            els.frameworkCode.dataset.current = els.frameworkCode.value || '';

            const levelOptions = editLevels[language] || editLevels.default;
            editSetSelectOptions(els.levelCode, levelOptions, currentLevel, '-- Chọn cấp độ --');
            els.levelCode.dataset.current = els.levelCode.value || '';
        }

        function syncEditSectionLanguageCodes(shouldRender = false) {
            const els = getEditSettingsElements();
            if (!els) return;

            const sectionLanguage = els.examMode.value === 'language_exam'
                ? (els.languageCode.value || null)
                : null;

            editSectionState = editSectionState.map((section) => Object.assign({}, section, {
                language_code: sectionLanguage
            }));

            if (shouldRender) {
                renderEditSections();
                return;
            }

            syncEditSectionsToHidden();
        }

        function editFormatThresholdNumber(value) {
            const numeric = Number(value || 0);

            if (!Number.isFinite(numeric)) {
                return '0';
            }

            return numeric.toFixed(2).replace(/\.00$/, '').replace(/(\.\d)0$/, '$1');
        }

        function syncEditJlptStandardScoreFields() {
            const els = getEditSettingsElements();

            if (!els) {
                return;
            }

            const isJlpt = els.examMode.value === 'language_exam'
                && els.languageCode.value === 'ja'
                && isEditStandardFramework(els.frameworkCode.value);
            const level = String(els.levelCode.value || '').toLowerCase();
            const passPoints = editJlptPassPoints[level];

            if (!isJlpt || !passPoints) {
                return;
            }

            els.totalScore.value = String(getEditStandardTotalScore(els.frameworkCode.value));

            if (els.passPoints) {
                els.passPoints.value = editFormatThresholdNumber(passPoints);
            }
        }

        function isEditStandardFramework(frameworkCode) {
            return frameworkCode === 'jlpt_like' || frameworkCode === editJftFrameworkCode;
        }

        function getEditStandardTotalScore(frameworkCode) {
            return frameworkCode === editJftFrameworkCode ? editJftTotalScore : 180;
        }

        function syncEditJftLevelSelection(els) {
            if (els.frameworkCode.value === editJftFrameworkCode) {
                els.levelCode.value = editJftLevelCode;
                els.levelCode.dataset.current = editJftLevelCode;

                const audioMaxPlaysInput = document.querySelector('input[name="audio_max_plays"]');

                if (audioMaxPlaysInput) {
                    audioMaxPlaysInput.value = editJftAudioMaxPlays;
                }
            } else if (els.levelCode.value === editJftLevelCode) {
                els.levelCode.value = '';
                els.levelCode.dataset.current = '';
            }
        }

        function renderEditJlptPassRulesPreview() {
            const els = getEditSettingsElements();

            if (!els || !els.jlptPassRulesPreview) {
                return;
            }

            const isJlpt = els.examMode.value === 'language_exam'
                && els.languageCode.value === 'ja'
                && isEditStandardFramework(els.frameworkCode.value);
            const level = String(els.levelCode.value || '').toLowerCase();
            const passPoints = editJlptPassPoints[level];
            const isJft = els.frameworkCode.value === editJftFrameworkCode;
            const rules = isJft ? editJftPassRules : (editJlptPassRules[level] || []);

            if (!isJlpt || !passPoints || rules.length === 0) {
                els.jlptPassRulesPreview.style.display = 'none';
                els.jlptPassRulesPreview.innerHTML = '';
                return;
            }

            const rows = rules.map((rule) => {
                const percent = rule.score > 0 ? Math.min(100, Math.max(0, (rule.min / rule.score) * 100)) : 0;

                return '<div class="ex-jlpt-rule-row">'
                    + '<div class="ex-jlpt-rule-top">'
                    + '<span class="ex-jlpt-rule-label">' + editEscapeHtml(rule.label) + '</span>'
                    + '<span class="ex-jlpt-rule-value">' + editEscapeHtml(editFormatThresholdNumber(rule.min)) + '/' + editEscapeHtml(editFormatThresholdNumber(rule.score)) + ' điểm</span>'
                    + '</div>'
                    + '<div class="ex-jlpt-rule-track"><div class="ex-jlpt-rule-bar" style="width:' + editEscapeHtml(String(percent)) + '%"></div></div>'
                    + '</div>';
            });

            els.jlptPassRulesPreview.innerHTML = '<div class="ex-jlpt-head">'
                + '<div class="ex-jlpt-icon"><i class="fa fa-shield"></i></div>'
                + '<div>'
                + '<div class="ex-jlpt-title">Chuẩn điểm ' + editEscapeHtml(isJft ? editJftExamLabel : 'JLPT ' + level.toUpperCase()) + '</div>'
                + '<div class="ex-jlpt-subtitle">' + (isJft ? 'Các mức đạt theo tổng điểm' : 'Quy tắc đỗ và điểm liệt theo hạng mục') + '</div>'
                + '</div>'
                + '<div class="ex-jlpt-pass-badge"><strong>' + editEscapeHtml(editFormatThresholdNumber(passPoints)) + '</strong><span>/' + getEditStandardTotalScore(els.frameworkCode.value) + ' điểm</span></div>'
                + '</div>'
                + '<div class="ex-jlpt-note"><i class="fa fa-info-circle"></i><span>' + (isJft ? 'Xét theo tổng điểm, không có điểm liệt theo từng phần.' : 'Thí sinh cần đủ điểm tổng và không được dưới điểm liệt ở bất kỳ hạng mục nào.') + '</span></div>'
                + '<div class="ex-jlpt-rule-list">' + rows.join('') + '</div>';
            els.jlptPassRulesPreview.style.display = 'block';
        }

        function renderEditPassThresholdPreview() {
            const els = getEditSettingsElements();

            if (!els || !els.passThresholdPreview || !els.sectionThresholdPreview) {
                return;
            }

            const totalScore = parseFloat(els.totalScore?.value || 0) || 0;
            const passPoints = parseFloat(els.passPoints?.value || 0) || 0;
            const passPercent = totalScore > 0
                ? Math.round((((passPoints / totalScore) * 100) + Number.EPSILON) * 100) / 100
                : 0;

            els.passThresholdPreview.textContent = 'Tương đương '
                + editFormatThresholdNumber(passPercent)
                + '% của tổng '
                + editFormatThresholdNumber(totalScore)
                + ' điểm.';
            renderEditJlptPassRulesPreview();
            els.sectionThresholdPreview.style.display = 'none';
            els.sectionThresholdPreview.innerHTML = '';
        }

        function calculateEditSectionTotals() {
            return editSectionState.reduce((acc, section) => {
                const count = parseInt(section.question_count, 10) || 0;
                const score = parseFloat(section.section_score) || 0;
                const duration = parseInt(section.duration_minutes, 10) || 0;

                if (section.question_bucket === 'manual') {
                    acc.manualCount += count;
                    acc.manualScore += score;
                } else {
                    acc.objectiveCount += count;
                    acc.objectiveScore += score;
                }

                acc.duration += duration;
                return acc;
            }, { objectiveCount: 0, manualCount: 0, objectiveScore: 0, manualScore: 0, duration: 0 });
        }

        function syncEditSectionsToHidden() {
            const els = getEditSettingsElements();
            if (!els || !els.hiddenSections) return;
            els.hiddenSections.value = JSON.stringify(editSectionState);
        }

        function getEditSectionAccent(section, index) {
            const key = String(section.skill_code || section.section_code || '').toLowerCase();
            const accents = [
                { match: ['vocabulary', 'moji', 'goi'], color: '#4f46e5', soft: '#eef2ff' },
                { match: ['grammar', 'bunpou'], color: '#f97316', soft: '#fff7ed' },
                { match: ['reading', 'dokkai'], color: '#0891b2', soft: '#ecfeff' },
                { match: ['listening', 'choukai'], color: '#16a34a', soft: '#f0fdf4' },
                { match: ['writing'], color: '#db2777', soft: '#fdf2f8' },
                { match: ['speaking'], color: '#7c3aed', soft: '#f5f3ff' },
                { match: ['general'], color: '#2563eb', soft: '#eff6ff' },
            ];
            const matched = accents.find((accent) => accent.match.some((needle) => key.includes(needle)));

            if (matched) {
                return matched;
            }

            return accents[index % accents.length];
        }

        function getEditSectionCorrectPoints(sec) {
            if (!sec) return 0;

            const count = parseInt(sec.question_count, 10) || 0;
            const score = parseFloat(sec.section_score) || 0;

            if (sec.correct_points !== undefined && sec.correct_points !== null && sec.correct_points !== '' && parseFloat(sec.correct_points) > 0) {
                return parseFloat(sec.correct_points);
            }

            if (count > 0 && score > 0) {
                return Math.round(((score / count) + Number.EPSILON) * 100) / 100;
            }

            const globalElem = document.getElementById('edit_correct_points');
            const globalPts = globalElem ? parseFloat(globalElem.value) || 0 : 0;

            if (globalPts > 0) {
                return globalPts;
            }

            if (count > 0) {
                return 1;
            }

            return 0;
        }

        function getEditSectionWrongPoints(sec) {
            if (!sec) return 0;

            if (sec.wrong_points !== undefined && sec.wrong_points !== null && sec.wrong_points !== '' && parseFloat(sec.wrong_points) >= 0) {
                return parseFloat(sec.wrong_points);
            }

            const globalElem = document.getElementById('edit_wrong_points');

            if (globalElem) {
                return parseFloat(globalElem.value) || 0;
            }

            return 0;
        }

        function syncDefaultEditCorrectPoints() {
            const correctPtsInput = document.getElementById('edit_correct_points');

            if (!correctPtsInput || correctPtsInput.dataset.userTouched === '1') return;

            if (editSectionState.length > 0) {
                for (let i = 0; i < editSectionState.length; i++) {
                    const sec = editSectionState[i];

                    if ((sec.question_bucket || 'objective') !== 'manual') {
                        const calculated = getEditSectionCorrectPoints(sec);

                        if (calculated > 0) {
                            correctPtsInput.value = calculated;

                            return;
                        }
                    }
                }
            }

            const els = getEditSettingsElements();

            if (!els) return;

            const mcCount = parseInt(els.mcCount?.value || 0, 10) || 0;
            const mcScore = parseFloat(els.mcScore?.value || 0) || 0;

            if (mcCount > 0 && mcScore > 0) {
                correctPtsInput.value = Math.round((mcScore / mcCount) * 100) / 100;
            } else if (!correctPtsInput.value || parseFloat(correctPtsInput.value) <= 0) {
                correctPtsInput.value = 1;
            }
        }

        function applyEditCorrectPointsToScores() {
            const correctPtsInput = document.getElementById('edit_correct_points');

            if (!correctPtsInput) return;

            const correctPts = parseFloat(correctPtsInput.value);
            const els = getEditSettingsElements();

            if (!els) return;

            if (!isNaN(correctPts) && correctPts >= 0) {
                if (editSectionState.length > 0) {
                    let updated = false;
                    editSectionState.forEach(function (section) {
                        if ((section.question_bucket || 'objective') !== 'manual') {
                            const count = parseInt(section.question_count, 10) || 0;
                            section.section_score = Math.round((correctPts * count) * 100) / 100;
                            updated = true;
                        }
                    });

                    if (updated) {
                        renderEditSections();
                        syncEditDerivedTotals();
                    }
                } else {
                    const mcCount = parseInt(els.mcCount?.value, 10) || 0;
                    const newMcScore = Math.round((correctPts * mcCount) * 100) / 100;

                    if (els.mcScore) els.mcScore.value = newMcScore;

                    if (els.totalScore) {
                        els.totalScore.value = Math.round(((newMcScore) + (parseFloat(els.essayScore?.value) || 0)) * 100) / 100;
                    }
                    renderEditPassThresholdPreview();
                }
            }
        }

        const editCorrectPointsElem = document.getElementById('edit_correct_points');

        if (editCorrectPointsElem) {
            editCorrectPointsElem.addEventListener('input', function () {
                editCorrectPointsElem.dataset.userTouched = '1';
                applyEditCorrectPointsToScores();
            });

            editCorrectPointsElem.addEventListener('change', function () {
                editCorrectPointsElem.dataset.userTouched = '1';
                applyEditCorrectPointsToScores();
            });
        }

        function applyEditWrongPointsToScores() {
            const wrongPtsInput = document.getElementById('edit_wrong_points');

            if (!wrongPtsInput) return;

            const wrongPts = parseFloat(wrongPtsInput.value) || 0;

            if (editSectionState.length > 0) {
                editSectionState.forEach(function (section) {
                    section.wrong_points = wrongPts;
                });
                renderEditSections();
            } else {
                renderEditSectionScoreBreakdownTable();
            }
        }

        const editWrongPointsElem = document.getElementById('edit_wrong_points');

        if (editWrongPointsElem) {
            editWrongPointsElem.addEventListener('input', applyEditWrongPointsToScores);
            editWrongPointsElem.addEventListener('change', applyEditWrongPointsToScores);
        }

        function _firstSyncEditDerivedTotals() {
            const els = getEditSettingsElements();

            if (!els) return;

            const totals = calculateEditSectionTotals();
            const hasSections = editSectionState.length > 0;

            if (hasSections) {
                els.mcCount.value = totals.objectiveCount;
                els.essayCount.value = totals.manualCount;
                els.mcScore.value = totals.objectiveScore.toFixed(2).replace(/\.00$/, '');
                els.essayScore.value = totals.manualScore.toFixed(2).replace(/\.00$/, '');
                els.totalScore.value = (totals.objectiveScore + totals.manualScore).toFixed(2).replace(/\.00$/, '');

                if (totals.duration > 0 && document.getElementById('edit_jft_timing_mode')?.value !== 'whole_exam') els.duration.value = totals.duration;

                if (totals.objectiveCount > 0 && totals.manualCount > 0) els.examType.value = 'mixed';
                else if (totals.manualCount > 0) els.examType.value = 'essay';
                else els.examType.value = 'multiple_choice';
            }

            syncEditJlptStandardScoreFields();
            syncDefaultEditCorrectPoints();

            if (els.structureBadges) {
                els.structureBadges.innerHTML = '';

                if (hasSections) {
                    [
                        { icon: 'fa-layer-group', text: editSectionState.length + ' phần' },
                        { icon: 'fa-check-square-o', text: (totals.objectiveCount + totals.manualCount) + ' câu' },
                        { icon: 'fa-star', text: (totals.objectiveScore + totals.manualScore).toFixed(2).replace(/\.00$/, '') + ' điểm' }
                    ].forEach((badge) => {
                        const span = document.createElement('span');
                        span.style.cssText = 'display:inline-flex;align-items:center;gap:6px;padding:6px 10px;border-radius:999px;background:#eff6ff;color:#1d4ed8;font-size:11px;font-weight:700';
                        span.innerHTML = `<i class="fa ${badge.icon}"></i> ${badge.text}`;
                        els.structureBadges.appendChild(span);
                    });
                }
            }
        }

        function updateEditTitleCharCounter() {
            const titleInput = document.getElementById('edit_title_input') || document.querySelector('#examSettingsForm [name="title"]');
            const counter = document.getElementById('edit_title_char_counter');

            if (!titleInput || !counter) return;

            const maxLen = 255;
            const currentLen = (titleInput.value || '').length;
            const remaining = Math.max(0, maxLen - currentLen);

            counter.textContent = 'Còn lại ' + remaining + ' ký tự';

            if (remaining < 20) {
                counter.style.color = '#e11d48';
                counter.style.fontWeight = '700';
            } else {
                counter.style.color = '#64748b';
                counter.style.fontWeight = '500';
            }
        }

        const editTitleElem = document.getElementById('edit_title_input') || document.querySelector('#examSettingsForm [name="title"]');

        if (editTitleElem) {
            editTitleElem.addEventListener('input', updateEditTitleCharCounter);
            editTitleElem.addEventListener('keyup', updateEditTitleCharCounter);
            editTitleElem.addEventListener('change', updateEditTitleCharCounter);
            updateEditTitleCharCounter();
        }

        function renderEditSectionScoreBreakdownTable() {
            const els = getEditSettingsElements();
            if (!els || !els.sectionScoreSummary) return;

            if (editSectionState.length === 0) {
                els.sectionScoreSummary.innerHTML = '<div style="padding:12px;border:1px dashed #cbd5e1;border-radius:12px;background:#fff;color:#64748b;font-size:12px;text-align:center"><i class="fa fa-info-circle"></i> Chưa cấu hình phần thi nào. Hãy thêm phần thi phía trên để hệ thống hiển thị bảng điểm từng phần.</div>';
                return;
            }

            const totalScore = parseFloat(els.totalScore ? els.totalScore.value : 0) || 0;
            let totalQuestions = 0;
            let totalScoreSum = 0;

            const rowsHtml = editSectionState.map((sec, idx) => {
                const count = parseInt(sec.question_count, 10) || 0;
                const score = parseFloat(sec.section_score) || 0;
                const correct = getEditSectionCorrectPoints(sec);
                const wrong = getEditSectionWrongPoints(sec);
                const pct = totalScore > 0 ? Math.round(((score / totalScore) * 100) * 10) / 10 : 0;

                totalQuestions += count;
                totalScoreSum += score;

                const isManual = (sec.question_bucket || 'objective') === 'manual';
                const bucketBadge = isManual
                    ? '<span style="padding:3px 8px;border-radius:6px;background:#fef2f2;color:#991b1b;font-size:11px;font-weight:600">Tự luận</span>'
                    : '<span style="padding:3px 8px;border-radius:6px;background:#f0fdf4;color:#166534;font-size:11px;font-weight:600">Trắc nghiệm</span>';

                return `
                    <tr>
                        <td style="padding:10px 12px;border-bottom:1px solid #f1f5f9;font-weight:600;color:#0f172a">
                            Phần ${idx + 1}: ${editEscapeHtml(sec.section_name || 'Chưa đặt tên')}
                            <div style="font-size:11px;color:#64748b;font-weight:normal">Kỹ năng: ${editEscapeHtml(sec.skill_code || 'general')}</div>
                        </td>
                        <td style="padding:10px 12px;border-bottom:1px solid #f1f5f9;text-align:center">${bucketBadge}</td>
                        <td style="padding:10px 12px;border-bottom:1px solid #f1f5f9;text-align:center;font-weight:700;color:#1e40af">${count} câu</td>
                        <td style="padding:10px 12px;border-bottom:1px solid #f1f5f9;text-align:center;font-weight:700;color:#15803d">${editFormatThresholdNumber(score)} điểm</td>
                        <td style="padding:10px 12px;border-bottom:1px solid #f1f5f9;text-align:center;font-weight:600;color:#0f172a">${editFormatThresholdNumber(correct)} đ/câu</td>
                        <td style="padding:10px 12px;border-bottom:1px solid #f1f5f9;text-align:center;font-weight:600;color:#0f172a">${editFormatThresholdNumber(wrong)} đ/câu</td>
                        <td style="padding:10px 12px;border-bottom:1px solid #f1f5f9;text-align:center;font-weight:600;color:#475569">${pct}%</td>
                    </tr>
                `;
            }).join('');

            els.sectionScoreSummary.innerHTML = `
                <div style="overflow-x:auto;border:1px solid #e2e8f0;border-radius:12px;background:#fff">
                    <table style="width:100%;border-collapse:collapse;font-size:13px;text-align:left">
                                <thead>
                                    <tr style="background:#f8fafc;color:#475569;border-bottom:1px solid #e2e8f0">
                                        <th style="padding:10px 12px">Phần thi</th>
                                        <th style="padding:10px 12px;text-align:center">Hình thức</th>
                                        <th style="padding:10px 12px;text-align:center">Số câu</th>
                                        <th style="padding:10px 12px;text-align:center">Điểm phần</th>
                                        <th style="padding:10px 12px;text-align:center">Điểm / câu (đúng)</th>
                                        <th style="padding:10px 12px;text-align:center">Điểm / câu (sai)</th>
                                        <th style="padding:10px 12px;text-align:center">Tỷ trọng</th>
                                    </tr>
                                </thead>
                        <tbody>
                            ${rowsHtml}
                        </tbody>
                        <tfoot>
                            <tr style="background:#f1f5f9;font-weight:700;color:#0f172a">
                                <td style="padding:10px 12px">Tổng cộng toàn bài</td>
                                <td></td>
                                <td style="padding:10px 12px;text-align:center;color:#1e40af">${totalQuestions} câu</td>
                                <td style="padding:10px 12px;text-align:center;color:#15803d">${editFormatThresholdNumber(totalScoreSum)} điểm</td>
                                <td style="padding:10px 12px;text-align:center">—</td>
                                <td style="padding:10px 12px;text-align:center">—</td>
                                <td style="padding:10px 12px;text-align:center">100%</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            `;
        }

        window.updateEditJftTimingMode = function() {
            renderEditSections();
            const els = getEditSettingsElements();
            if (els?.duration) els.duration.readOnly = editSectionState.length > 0 && document.getElementById('edit_jft_timing_mode')?.value !== 'whole_exam';
        };

        function syncEditDerivedTotals() {
            const els = getEditSettingsElements();

            if (!els) return;

            const totals = calculateEditSectionTotals();
            const hasSections = editSectionState.length > 0;

            if (hasSections) {
                els.mcCount.value = totals.objectiveCount;
                els.essayCount.value = totals.manualCount;
                els.mcScore.value = totals.objectiveScore.toFixed(2).replace(/\.00$/, '');
                els.essayScore.value = totals.manualScore.toFixed(2).replace(/\.00$/, '');
                els.totalScore.value = (totals.objectiveScore + totals.manualScore).toFixed(2).replace(/\.00$/, '');

                if (totals.duration > 0 && document.getElementById('edit_jft_timing_mode')?.value !== 'whole_exam') els.duration.value = totals.duration;

                if (totals.objectiveCount > 0 && totals.manualCount > 0) els.examType.value = 'mixed';
                else if (totals.manualCount > 0) els.examType.value = 'essay';
                else els.examType.value = 'multiple_choice';
            }

            syncEditJlptStandardScoreFields();
            syncDefaultEditCorrectPoints();
            renderEditSectionScoreBreakdownTable();

            if (els.structureBadges) {
                els.structureBadges.innerHTML = '';

                if (hasSections) {
                    [
                        { icon: 'fa-layer-group', text: editSectionState.length + ' phần' },
                        { icon: 'fa-check-square-o', text: (totals.objectiveCount + totals.manualCount) + ' câu' },
                        { icon: 'fa-star', text: (totals.objectiveScore + totals.manualScore).toFixed(2).replace(/\.00$/, '') + ' điểm' }
                    ].forEach((badge) => {
                        const span = document.createElement('span');
                        span.style.cssText = 'display:inline-flex;align-items:center;gap:6px;padding:6px 10px;border-radius:999px;background:#eff6ff;color:#1d4ed8;font-size:11px;font-weight:700';
                        span.innerHTML = `<i class="fa ${badge.icon}"></i> ${badge.text}`;
                        els.structureBadges.appendChild(span);
                    });
                }
            }

            updateEditFormLocks();
            renderEditPassThresholdPreview();
            syncEditSectionsToHidden();
            renderRandomSectionStructureBoard();
        }

        function renderEditSections() {
            const els = getEditSettingsElements();

            if (!els) return;

            els.sectionList.innerHTML = '';
            els.sectionEmpty.style.display = editSectionState.length > 0 ? 'none' : 'block';

            const isTemplate = els.structureMode && (els.structureMode.value === 'template' || isEditLanguageExamStandardStructure());
            const isJlpt = els.languageCode && els.languageCode.value === 'ja' && els.frameworkCode && isEditStandardFramework(els.frameworkCode.value);

            editSectionState.forEach((section, index) => {
                const wrap = document.createElement('div');
                const accent = getEditSectionAccent(section, index);
                const secCorrectPts = getEditSectionCorrectPoints(section);
                const secWrongPts = getEditSectionWrongPoints(section);

                wrap.dataset.sectionEditorCode = String(section.section_code || '');
                wrap.className = 'ex-section-edit-card';
                wrap.style.setProperty('--section-accent', accent.color);
                wrap.style.setProperty('--section-accent-soft', accent.soft);
                const bucketDisabled = isTemplate ? 'disabled' : '';
                const bucketBg = isTemplate ? 'background-color:#f1f5f9; cursor:not-allowed;' : '';
                wrap.innerHTML = `
                    <div class="ex-section-edit-head">
                        <div>
                            <div class="ex-section-edit-title">Phần ${index + 1}: ${editEscapeHtml(section.section_name || 'Chưa đặt tên')}</div>
                            <div class="ex-section-edit-meta">
                                <span><i class="fa fa-tag"></i> ${editEscapeHtml(section.skill_code || 'general')}</span>
                                <span><i class="fa fa-check-square-o"></i> ${editEscapeHtml(editBucketLabel(section.question_bucket || 'objective'))}</span>
                                <span><i class="fa fa-check"></i> Đúng: ${editEscapeHtml(secCorrectPts)}đ/câu</span>
                                <span><i class="fa fa-times"></i> Trừ: ${editEscapeHtml(secWrongPts)}đ/câu</span>
                                <span><i class="fa fa-list"></i> ${editEscapeHtml(editFormatTypeSummary(section.question_types))}</span>
                                <span><i class="fa fa-star"></i> ${editEscapeHtml(section.section_score || 0)} điểm</span>
                            </div>
                        </div>
                        <button type="button" class="ex-danger-circle" onclick="removeEditSectionRow(${index})" title="Xóa phần thi"><i class="fa fa-trash"></i></button>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group"><label>Tên phần</label><input type="text" class="form-control" style="border-radius:8px" value="${editEscapeHtml(section.section_name || '')}" onchange="updateEditSectionField(${index}, 'section_name', this.value)"></div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nhóm chấm điểm (Kỹ năng)</label>
                                <select class="form-control" style="border-radius:8px" onchange="updateEditSectionField(${index}, 'skill_code', this.value)">
                                    <option value="general" ${section.skill_code === 'general' ? 'selected' : ''}>Tổng hợp (General)</option>
                                    <option value="listening" ${section.skill_code === 'listening' ? 'selected' : ''}>Nghe (Listening)</option>
                                    <option value="reading" ${section.skill_code === 'reading' ? 'selected' : ''}>Đọc (Reading)</option>
                                    <option value="writing" ${section.skill_code === 'writing' ? 'selected' : ''}>Viết (Writing)</option>
                                    <option value="speaking" ${section.skill_code === 'speaking' ? 'selected' : ''}>Nói (Speaking)</option>
                                    <option value="grammar" ${section.skill_code === 'grammar' ? 'selected' : ''}>Ngữ pháp / Từ vựng</option>
                                    <option value="custom" ${!['general', 'listening', 'reading', 'writing', 'speaking', 'grammar'].includes(section.skill_code) ? 'selected' : ''}>Tùy chỉnh khác...</option>
                                </select>
                                ${!['general', 'listening', 'reading', 'writing', 'speaking', 'grammar'].includes(section.skill_code) ? `
                                    <input type="text" class="form-control" style="border-radius:8px;margin-top:8px" value="${editEscapeHtml(section.skill_code || '')}" placeholder="Nhập mã kỹ năng khác..." onchange="updateEditSectionField(${index}, 'skill_code', this.value)">
                                ` : ''}
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Hình thức chấm</label>
                                <select class="form-control" style="border-radius:8px; ${(isTemplate || ['speaking'].includes(section.skill_code)) ? 'background-color:#f1f5f9; cursor:not-allowed;' : ''}" onchange="updateEditSectionField(${index}, 'question_bucket', this.value)" ${(isTemplate || ['speaking'].includes(section.skill_code)) ? 'disabled' : ''}>
                                    <option value="objective" ${section.question_bucket === 'objective' && !['speaking'].includes(section.skill_code) ? 'selected' : ''}>Trắc nghiệm / tự động</option>
                                    <option value="manual" ${(['speaking'].includes(section.skill_code) || section.question_bucket === 'manual') ? 'selected' : ''}>Tự luận / chấm tay</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group"><label>Số câu</label><input type="number" class="form-control" style="border-radius:8px" value="${editEscapeHtml(section.question_count || 1)}" onchange="updateEditSectionField(${index}, 'question_count', this.value)"></div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group"><label>Điểm phần</label><input type="number" step="0.5" class="form-control" style="border-radius:8px" value="${editEscapeHtml(section.section_score || 1)}" onchange="updateEditSectionField(${index}, 'section_score', this.value)"></div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group"><label>Điểm câu đúng</label><input type="number" step="0.01" min="0" class="form-control" style="border-radius:8px" value="${editEscapeHtml(secCorrectPts)}" onchange="updateEditSectionField(${index}, 'correct_points', this.value)" placeholder="Tự động"></div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group"><label>Điểm câu sai (trừ)</label><input type="number" step="0.01" min="0" class="form-control" style="border-radius:8px" value="${editEscapeHtml(secWrongPts)}" onchange="updateEditSectionField(${index}, 'wrong_points', this.value)" placeholder="0 = không trừ"></div>
                        </div>
                        <div class="col-md-2" ${els.frameworkCode.value === editJftFrameworkCode && document.getElementById('edit_jft_timing_mode')?.value === 'whole_exam' ? 'hidden' : ''}>
                            <div class="form-group"><label>Thời lượng (phút)</label><input type="number" class="form-control" style="border-radius:8px" value="${editEscapeHtml(section.duration_minutes || '')}" onchange="updateEditSectionField(${index}, 'duration_minutes', this.value)"></div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group"><label>Loại câu hỏi áp dụng</label><div class="ex-type-picker">${renderEditTypePicker(index, section.question_types || [])}</div></div>
                        </div>
                    </div>
                    <div class="form-group" style="margin-bottom:0">
                        <label>Ghi chú</label>
                        <textarea class="form-control" style="border-radius:8px;min-height:72px" onchange="updateEditSectionField(${index}, 'instructions', this.value)">${editEscapeHtml(section.instructions || '')}</textarea>
                    </div>
                    ${els.frameworkCode.value === editJftFrameworkCode ? window.JftExamConfig.languageField(section, index, 'updateEditSectionField') : ''}
                    ${isJlpt ? renderEditMondaisList(index, section.mondais) : ''}
                `;

                els.sectionList.appendChild(wrap);
            });

            syncEditDerivedTotals();
            syncEditSectionsToHidden();
        }

        function renderEditMondaisList(sectionIndex, mondais) {
            if (!mondais) {
                mondais = [];
            }
            let html = `
                <div class="ex-mondai-panel">
                    <div class="ex-mondai-panel-head">
                        <h4 class="ex-mondai-panel-title"><i class="fa fa-folder-open-o" style="color:#2563eb"></i> Cấu trúc dạng bài (Mondai)</h4>
                        <button type="button" class="ex-btn ex-btn-primary" onclick="addEditMondai(${sectionIndex})">
                            <i class="fa fa-plus"></i> Thêm Mondai
                        </button>
                    </div>
                    <p style="margin:0 0 12px;color:#64748b;font-size:12px">Đổi số câu sẽ giữ nguyên tổng điểm Mondai và chia lại điểm từng câu khi cập nhật. Câu hỏi dư cần xóa riêng trong danh sách câu hỏi.</p>
                    <div class="ex-mondai-list" id="edit_mondai_list_${sectionIndex}">
            `;

            if (mondais.length === 0) {
                html += `<div style="text-align:center;font-size:12px;color:#64748b;padding:16px;border:1px dashed #cbd5e1;border-radius:14px;background:#fff">Chưa có dạng bài nào.</div>`;
            } else {
                mondais.forEach((mondai, mIndex) => {
                    const uniformSelected = (mondai.scoring_mode || 'uniform') === 'uniform' ? 'selected' : '';
                    const customSelected = (mondai.scoring_mode || 'uniform') === 'custom' ? 'selected' : '';
                    const pointsDisplay = (mondai.scoring_mode || 'uniform') === 'uniform' ? '' : 'display: none;';
                    const scoreModeLabel = (mondai.scoring_mode || 'uniform') === 'uniform' ? 'Điểm đều' : 'Tùy chọn câu';
                    const parsedTotalScore = parseFloat(mondai.total_score || 0);
                    const totalScore = Number.isFinite(parsedTotalScore) ? parsedTotalScore : 0;
                    const questionCount = parseInt(mondai.question_count || 0, 10) || 0;

                    html += `
                        <div class="ex-mondai-card">
                            <button type="button" class="ex-danger-circle" style="position:absolute;top:10px;right:10px;z-index:5;width:30px;height:30px" onclick="event.stopPropagation(); removeEditMondai(${sectionIndex}, ${mIndex})" title="Xóa Mondai">
                                <i class="fa fa-times"></i>
                            </button>
                            <div class="ex-mondai-card-head">
                                <div class="ex-mondai-title">
                                    <span class="ex-mondai-index">${mIndex + 1}</span>
                                    <span>${editEscapeHtml(mondai.mondai_name || ('Mondai ' + (mIndex + 1)))}</span>
                                </div>
                                <div class="ex-mondai-meta">
                                    <span>${questionCount} câu</span>
                                    <span>${totalScore.toFixed(2).replace(/\.00$/, '')} điểm</span>
                                    <span>${editEscapeHtml(scoreModeLabel)}</span>
                                </div>
                            </div>
                            <div class="ex-mondai-grid">
                                <div class="ex-mondai-field">
                                    <label>Tên Mondai</label>
                                    <input type="text" class="form-control input-sm" value="${editEscapeHtml(mondai.mondai_name || '')}" onchange="updateEditMondaiField(${sectionIndex}, ${mIndex}, 'mondai_name', this.value)">
                                </div>
                                <div class="ex-mondai-field">
                                    <label>Mã dạng bài</label>
                                    <input type="text" class="form-control input-sm" value="${editEscapeHtml(mondai.mondai_code || '')}" onchange="updateEditMondaiField(${sectionIndex}, ${mIndex}, 'mondai_code', this.value)">
                                </div>
                                <div class="ex-mondai-field">
                                    <label>Số câu</label>
                                    <input type="number" min="0" class="form-control input-sm" value="${editEscapeHtml(mondai.question_count || 0)}" onchange="updateEditMondaiField(${sectionIndex}, ${mIndex}, 'question_count', this.value)">
                                </div>
                                <div class="ex-mondai-field">
                                    <label>Tính điểm</label>
                                    <select class="form-control input-sm" onchange="updateEditMondaiField(${sectionIndex}, ${mIndex}, 'scoring_mode', this.value)">
                                        <option value="uniform" ${uniformSelected}>Điểm đều</option>
                                        <option value="custom" ${customSelected}>Tùy chọn câu</option>
                                    </select>
                                </div>
                                <div class="ex-mondai-field" style="${pointsDisplay}" id="edit_points_per_q_field_${sectionIndex}_${mIndex}">
                                    <label>Điểm / câu</label>
                                    <input type="number" min="0" step="0.001" class="form-control input-sm" value="${editEscapeHtml(mondai.points_per_question || 1.00)}" onchange="updateEditMondaiField(${sectionIndex}, ${mIndex}, 'points_per_question', this.value)">
                                </div>
                                <div class="ex-mondai-field">
                                    <label>Tổng điểm</label>
                                    <input type="number" min="0" step="0.5" class="form-control input-sm" value="${editEscapeHtml(mondai.total_score || 0.00)}" onchange="updateEditMondaiField(${sectionIndex}, ${mIndex}, 'total_score', this.value)">
                                </div>
                                ${getEditSettingsElements().frameworkCode.value === editJftFrameworkCode ? window.JftExamConfig.pointsField(mondai, sectionIndex, mIndex, 'updateEditMondaiField') : ''}
                                <div class="ex-mondai-field ex-mondai-field-full">
                                    <label>Mô tả hiển thị trước Mondai</label>
                                    <textarea class="form-control input-sm" rows="3" onchange="updateEditMondaiField(${sectionIndex}, ${mIndex}, 'instructions', this.value)">${editEscapeHtml(mondai.instructions || '')}</textarea>
                                </div>
                            </div>
                        </div>
                    `;
                });
            }

            html += `
                    </div>
                </div>
            `;
            return html;
        }

        function syncEditSectionTotalsFromMondais(sectionIndex) {
            const section = editSectionState[sectionIndex];
            if (!section || !Array.isArray(section.mondais)) return;

            const totals = section.mondais.reduce((acc, mondai) => {
                acc.questionCount += Math.max(0, parseInt(mondai.question_count || 0, 10) || 0);
                acc.sectionScore += Math.max(0, parseFloat(mondai.total_score || 0) || 0);

                return acc;
            }, { questionCount: 0, sectionScore: 0 });

            section.question_count = totals.questionCount;
            section.section_score = Math.round(totals.sectionScore * 100) / 100;
            section.pass_question_count = Math.min(
                Math.max(0, parseInt(section.pass_question_count || 0, 10) || 0),
                totals.questionCount
            );
        }

        window.addEditMondai = function(sectionIndex) {
            if (!editSectionState[sectionIndex]) return;
            if (!editSectionState[sectionIndex].mondais) {
                editSectionState[sectionIndex].mondais = [];
            }
            const mIndex = editSectionState[sectionIndex].mondais.length + 1;
            editSectionState[sectionIndex].mondais.push({
                mondai_name: 'Mondai ' + mIndex,
                mondai_code: 'mondai_' + mIndex,
                scoring_mode: 'uniform',
                points_per_question: 1,
                total_score: 5,
                question_count: 5,
                instructions: ''
            });
            syncEditSectionTotalsFromMondais(sectionIndex);
            renderEditSections();
        };

        window.removeEditMondai = async function(sectionIndex, mIndex) {
            if (!editSectionState[sectionIndex] || !editSectionState[sectionIndex].mondais) return;
            const mondai = editSectionState[sectionIndex].mondais[mIndex] || {};
            const name = mondai.mondai_name || ('Mondai ' + (mIndex + 1));
            const confirmed = await window.centerConfirmModal('examActionConfirm', {
                message: 'Xóa "' + name + '" khỏi cấu trúc đề?'
            });
            if (!confirmed) return;

            editSectionState[sectionIndex].mondais.splice(mIndex, 1);
            syncEditSectionTotalsFromMondais(sectionIndex);
            renderEditSections();
        };

        window.updateEditMondaiField = function(sectionIndex, mIndex, field, value) {
            if (!editSectionState[sectionIndex] || !editSectionState[sectionIndex].mondais || !editSectionState[sectionIndex].mondais[mIndex]) return;
            const mondai = editSectionState[sectionIndex].mondais[mIndex];

            if (field.startsWith('question_point_')) {
                window.JftExamConfig.updatePoint(mondai, field, value);
            } else if (field === 'question_count') {
                const previousCount = Math.max(0, parseInt(mondai.question_count, 10) || 0);
                const nextCount = Math.max(0, parseInt(value, 10) || 0);

                if (previousCount !== nextCount) {
                    mondai.question_count = nextCount;

                    if (nextCount > 0) {
                        const totalCents = Math.round((parseFloat(mondai.total_score) || 0) * 100);
                        mondai.points_per_question = Math.floor(totalCents / nextCount) / 100;
                        mondai.scoring_mode = totalCents % nextCount === 0 ? 'uniform' : 'custom';
                    }
                }
            } else if (field === 'points_per_question') {
                mondai.points_per_question = parseFloat(value) || 0;
                if (mondai.scoring_mode === 'uniform') {
                    mondai.total_score = mondai.question_count * mondai.points_per_question;
                }
            } else if (field === 'total_score') {
                mondai.total_score = parseFloat(value) || 0;
                if (mondai.scoring_mode === 'uniform' && mondai.question_count > 0) {
                    mondai.points_per_question = Math.round(((mondai.total_score / mondai.question_count) + Number.EPSILON) * 1000) / 1000;
                }
            } else if (field === 'scoring_mode') {
                mondai.scoring_mode = value;
            } else {
                mondai[field] = value;
            }

            if (getEditSettingsElements().frameworkCode.value === editJftFrameworkCode && mondai.scoring_mode === 'custom') {
                if (field === 'total_score') mondai.question_points = [];
                window.JftExamConfig.pointsField(mondai, sectionIndex, mIndex, 'updateEditMondaiField');
            }
            syncEditSectionTotalsFromMondais(sectionIndex);
            renderEditSections();
        };

        function getEditLanguageSuggestedSections(language, framework, level) {
            if (language === 'ja' && framework === editJftFrameworkCode) {
                return editJftSectionTemplate;
            }

            const languageMap = editSuggestedStructures.language_exam[language] || {};
            const normalizedLevel = String(level || '').trim().toLowerCase();

            if (!normalizedLevel) {
                return languageMap[framework] || languageMap.internal_standard || [];
            }

            if (language === 'ja' && framework === 'jlpt_like') {
                if (normalizedLevel === 'n5') {
                    return [
                        {
                            section_code: 'jlpt_moji_goi',
                            section_name: 'Chữ - Từ vựng',
                            skill_code: 'vocabulary',
                            question_bucket: 'objective',
                            question_count: 35,
                            section_score: 60,
                            duration_minutes: 25,
                            question_types: ['CHON_MOT'],
                            instructions: 'Chữ Hán, từ vựng và cách đọc.',
                            mondais: [
                                { mondai_name: 'Mondai 1: Cách đọc chữ Hán', mondai_code: 'mondai_1', scoring_mode: 'uniform', points_per_question: 1.5, total_score: 18, question_count: 12 },
                                { mondai_name: 'Mondai 2: Cách viết chữ Hán', mondai_code: 'mondai_2', scoring_mode: 'uniform', points_per_question: 1.5, total_score: 12, question_count: 8 },
                                { mondai_name: 'Mondai 3: Điền từ ngữ cảnh', mondai_code: 'mondai_3', scoring_mode: 'uniform', points_per_question: 1.8, total_score: 18, question_count: 10 },
                                { mondai_name: 'Mondai 4: Tìm từ đồng nghĩa', mondai_code: 'mondai_4', scoring_mode: 'uniform', points_per_question: 2.4, total_score: 12, question_count: 5 }
                            ]
                        },
                        {
                            section_code: 'jlpt_bunpou_dokkai',
                            section_name: 'Ngữ pháp - Đọc hiểu',
                            skill_code: 'reading',
                            question_bucket: 'objective',
                            question_count: 30,
                            section_score: 60,
                            duration_minutes: 50,
                            question_types: ['CHON_MOT', 'CHON_TU_DROP', 'KEO_THA_CHU', 'DOC_DOAN_TRAC_NGHIEM'],
                            instructions: 'Ngữ pháp và đọc hiểu.',
                            mondais: [
                                { mondai_name: 'Mondai 1: Ngữ pháp trong câu', mondai_code: 'mondai_1', scoring_mode: 'uniform', points_per_question: 1.25, total_score: 20, question_count: 16 },
                                { mondai_name: 'Mondai 2: Tổ chức câu', mondai_code: 'mondai_2', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 },
                                { mondai_name: 'Mondai 3: Ngữ pháp đoạn văn', mondai_code: 'mondai_3', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 },
                                { mondai_name: 'Mondai 4: Đọc hiểu đoạn ngắn/trung', mondai_code: 'mondai_4', scoring_mode: 'uniform', points_per_question: 4, total_score: 12, question_count: 3 },
                                { mondai_name: 'Mondai 5: Tìm kiếm thông tin', mondai_code: 'mondai_5', scoring_mode: 'uniform', points_per_question: 8, total_score: 8, question_count: 1 }
                            ]
                        },
                        {
                            section_code: 'jlpt_choukai',
                            section_name: 'Nghe hiểu',
                            skill_code: 'listening',
                            question_bucket: 'objective',
                            question_count: 24,
                            section_score: 60,
                            duration_minutes: 30,
                            question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'],
                            instructions: 'Nghe hiểu hội thoại ngắn.',
                            mondais: [
                                { mondai_name: 'Mondai 1: Nghe hiểu chủ đề', mondai_code: 'mondai_1', scoring_mode: 'uniform', points_per_question: 2.57, total_score: 18, question_count: 7 },
                                { mondai_name: 'Mondai 2: Nghe hiểu điểm', mondai_code: 'mondai_2', scoring_mode: 'uniform', points_per_question: 2.5, total_score: 15, question_count: 6 },
                                { mondai_name: 'Mondai 3: Nghe diễn đạt lời nói', mondai_code: 'mondai_3', scoring_mode: 'uniform', points_per_question: 2.4, total_score: 12, question_count: 5 },
                                { mondai_name: 'Mondai 4: Nghe phản xạ nhanh', mondai_code: 'mondai_4', scoring_mode: 'uniform', points_per_question: 2.5, total_score: 15, question_count: 6 }
                            ]
                        }
                    ];
                }

                if (normalizedLevel === 'n4') {
                    return [
                        {
                            section_code: 'jlpt_moji_goi',
                            section_name: 'Chữ - Từ vựng',
                            skill_code: 'vocabulary',
                            question_bucket: 'objective',
                            question_count: 35,
                            section_score: 60,
                            duration_minutes: 30,
                            question_types: ['CHON_MOT'],
                            instructions: 'Chữ Hán, từ vựng và cách đọc.',
                            mondais: [
                                { mondai_name: 'Mondai 1: Cách đọc chữ Hán', mondai_code: 'mondai_1', scoring_mode: 'uniform', points_per_question: 1.67, total_score: 15, question_count: 9 },
                                { mondai_name: 'Mondai 2: Cách viết chữ Hán', mondai_code: 'mondai_2', scoring_mode: 'uniform', points_per_question: 1.67, total_score: 10, question_count: 6 },
                                { mondai_name: 'Mondai 3: Điền từ ngữ cảnh', mondai_code: 'mondai_3', scoring_mode: 'uniform', points_per_question: 1.5, total_score: 15, question_count: 10 },
                                { mondai_name: 'Mondai 4: Tìm từ đồng nghĩa', mondai_code: 'mondai_4', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 },
                                { mondai_name: 'Mondai 5: Cách dùng từ', mondai_code: 'mondai_5', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 }
                            ]
                        },
                        {
                            section_code: 'jlpt_bunpou_dokkai',
                            section_name: 'Ngữ pháp - Đọc hiểu',
                            skill_code: 'reading',
                            question_bucket: 'objective',
                            question_count: 29,
                            section_score: 60,
                            duration_minutes: 60,
                            question_types: ['CHON_MOT', 'CHON_TU_DROP', 'KEO_THA_CHU', 'DOC_DOAN_TRAC_NGHIEM'],
                            instructions: 'Ngữ pháp và đọc hiểu.',
                            mondais: [
                                { mondai_name: 'Mondai 1: Ngữ pháp trong câu', mondai_code: 'mondai_1', scoring_mode: 'uniform', points_per_question: 1.33, total_score: 20, question_count: 15 },
                                { mondai_name: 'Mondai 2: Tổ chức câu', mondai_code: 'mondai_2', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 },
                                { mondai_name: 'Mondai 3: Ngữ pháp đoạn văn', mondai_code: 'mondai_3', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 },
                                { mondai_name: 'Mondai 4: Đọc hiểu đoạn ngắn/trung', mondai_code: 'mondai_4', scoring_mode: 'uniform', points_per_question: 4, total_score: 12, question_count: 3 },
                                { mondai_name: 'Mondai 5: Tìm kiếm thông tin', mondai_code: 'mondai_5', scoring_mode: 'uniform', points_per_question: 8, total_score: 8, question_count: 1 }
                            ]
                        },
                        {
                            section_code: 'jlpt_choukai',
                            section_name: 'Nghe hiểu',
                            skill_code: 'listening',
                            question_bucket: 'objective',
                            question_count: 28,
                            section_score: 60,
                            duration_minutes: 35,
                            question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'],
                            instructions: 'Nghe hiểu hội thoại ngắn.',
                            mondais: [
                                { mondai_name: 'Mondai 1: Nghe hiểu chủ đề', mondai_code: 'mondai_1', scoring_mode: 'uniform', points_per_question: 2, total_score: 16, question_count: 8 },
                                { mondai_name: 'Mondai 2: Nghe hiểu điểm', mondai_code: 'mondai_2', scoring_mode: 'uniform', points_per_question: 2, total_score: 14, question_count: 7 },
                                { mondai_name: 'Mondai 3: Nghe diễn đạt lời nói', mondai_code: 'mondai_3', scoring_mode: 'uniform', points_per_question: 2.4, total_score: 12, question_count: 5 },
                                { mondai_name: 'Mondai 4: Nghe phản xạ nhanh', mondai_code: 'mondai_4', scoring_mode: 'uniform', points_per_question: 2.25, total_score: 18, question_count: 8 }
                            ]
                        }
                    ];
                }

                if (normalizedLevel === 'n3') {
                    return [
                        {
                            section_code: 'jlpt_moji_goi',
                            section_name: 'Chữ - Từ vựng',
                            skill_code: 'vocabulary',
                            question_bucket: 'objective',
                            question_count: 40,
                            section_score: 60,
                            duration_minutes: 30,
                            question_types: ['CHON_MOT'],
                            instructions: 'Từ vựng / Chữ Hán N3.',
                            mondais: [
                                { mondai_name: 'Mondai 1: Cách đọc chữ Hán', mondai_code: 'mondai_1', scoring_mode: 'uniform', points_per_question: 1, total_score: 8, question_count: 8 },
                                { mondai_name: 'Mondai 2: Cách viết chữ Hán', mondai_code: 'mondai_2', scoring_mode: 'uniform', points_per_question: 1, total_score: 6, question_count: 6 },
                                { mondai_name: 'Mondai 3: Cấu tạo từ', mondai_code: 'mondai_3', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 },
                                { mondai_name: 'Mondai 4: Điền từ ngữ cảnh', mondai_code: 'mondai_4', scoring_mode: 'uniform', points_per_question: 2, total_score: 22, question_count: 11 },
                                { mondai_name: 'Mondai 5: Đồng nghĩa', mondai_code: 'mondai_5', scoring_mode: 'uniform', points_per_question: 1.4, total_score: 7, question_count: 5 },
                                { mondai_name: 'Mondai 6: Cách dùng từ', mondai_code: 'mondai_6', scoring_mode: 'uniform', points_per_question: 1.4, total_score: 7, question_count: 5 }
                            ]
                        },
                        {
                            section_code: 'jlpt_bunpou_dokkai',
                            section_name: 'Ngữ pháp - Đọc hiểu',
                            skill_code: 'reading',
                            question_bucket: 'objective',
                            question_count: 34,
                            section_score: 60,
                            duration_minutes: 70,
                            question_types: ['CHON_MOT', 'CHON_TU_DROP', 'KEO_THA_CHU', 'DOC_DOAN_TRAC_NGHIEM'],
                            instructions: 'Ngữ pháp và Đọc hiểu N3.',
                            mondais: [
                                { mondai_name: 'Mondai 1: Ngữ pháp trong câu', mondai_code: 'mondai_1', scoring_mode: 'uniform', points_per_question: 1, total_score: 13, question_count: 13 },
                                { mondai_name: 'Mondai 2: Tổ chức câu', mondai_code: 'mondai_2', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 },
                                { mondai_name: 'Mondai 3: Ngữ pháp đoạn văn', mondai_code: 'mondai_3', scoring_mode: 'uniform', points_per_question: 1.75, total_score: 7, question_count: 4 },
                                { mondai_name: 'Mondai 4: Đọc hiểu đoạn ngắn', mondai_code: 'mondai_4', scoring_mode: 'uniform', points_per_question: 3, total_score: 12, question_count: 4 },
                                { mondai_name: 'Mondai 5: Đọc hiểu đoạn trung', mondai_code: 'mondai_5', scoring_mode: 'uniform', points_per_question: 2, total_score: 12, question_count: 6 },
                                { mondai_name: 'Mondai 6: Tìm kiếm thông tin', mondai_code: 'mondai_6', scoring_mode: 'uniform', points_per_question: 3, total_score: 6, question_count: 2 }
                            ]
                        },
                        {
                            section_code: 'jlpt_choukai',
                            section_name: 'Nghe hiểu',
                            skill_code: 'listening',
                            question_bucket: 'objective',
                            question_count: 28,
                            section_score: 60,
                            duration_minutes: 40,
                            question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'],
                            instructions: 'Nghe hiểu N3.',
                            mondais: [
                                { mondai_name: 'Mondai 1: Nghe hiểu chủ đề', mondai_code: 'mondai_1', scoring_mode: 'uniform', points_per_question: 2.5, total_score: 15, question_count: 6 },
                                { mondai_name: 'Mondai 2: Nghe hiểu điểm', mondai_code: 'mondai_2', scoring_mode: 'uniform', points_per_question: 2.5, total_score: 15, question_count: 6 },
                                { mondai_name: 'Mondai 3: Nghe hiểu khái quát', mondai_code: 'mondai_3', scoring_mode: 'uniform', points_per_question: 3, total_score: 9, question_count: 3 },
                                { mondai_name: 'Mondai 4: Nghe diễn đạt lời nói', mondai_code: 'mondai_4', scoring_mode: 'uniform', points_per_question: 2, total_score: 8, question_count: 4 },
                                { mondai_name: 'Mondai 5: Nghe phản xạ nhanh', mondai_code: 'mondai_5', scoring_mode: 'uniform', points_per_question: 1.44, total_score: 13, question_count: 9 }
                            ]
                        }
                    ];
                }

                if (normalizedLevel === 'n2') {
                    return [
                        {
                            section_code: 'jlpt_knowledge_reading',
                            section_name: 'Kiến thức ngôn ngữ & Đọc hiểu',
                            skill_code: 'reading',
                            question_bucket: 'objective',
                            question_count: 76,
                            section_score: 120,
                            duration_minutes: 105,
                            question_types: ['CHON_MOT', 'CHON_TU_DROP', 'KEO_THA_CHU', 'DOC_DOAN_TRAC_NGHIEM'],
                            instructions: 'Gộp Từ vựng, Ngữ pháp và Đọc hiểu thành một phần chung.',
                            mondais: [
                                { mondai_name: 'Mondai 1: Cách đọc chữ Hán', mondai_code: 'mondai_1', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 },
                                { mondai_name: 'Mondai 2: Tìm từ ngữ cảnh', mondai_code: 'mondai_2', scoring_mode: 'uniform', points_per_question: 1.43, total_score: 10, question_count: 7 },
                                { mondai_name: 'Mondai 3: Đồng nghĩa', mondai_code: 'mondai_3', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 },
                                { mondai_name: 'Mondai 4: Cách dùng từ', mondai_code: 'mondai_4', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 },
                                { mondai_name: 'Mondai 5: Ngữ pháp trong câu', mondai_code: 'mondai_5', scoring_mode: 'uniform', points_per_question: 1.25, total_score: 15, question_count: 12 },
                                { mondai_name: 'Mondai 6: Tổ chức câu', mondai_code: 'mondai_6', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 },
                                { mondai_name: 'Mondai 7: Ngữ pháp đoạn văn', mondai_code: 'mondai_7', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 },
                                { mondai_name: 'Mondai 8: Đọc hiểu ngắn', mondai_code: 'mondai_8', scoring_mode: 'uniform', points_per_question: 1.111, total_score: 10, question_count: 9 },
                                { mondai_name: 'Mondai 9: Đọc hiểu trung', mondai_code: 'mondai_9', scoring_mode: 'uniform', points_per_question: 1.364, total_score: 15, question_count: 11 },
                                { mondai_name: 'Mondai 10: Đọc hiểu so sánh', mondai_code: 'mondai_10', scoring_mode: 'uniform', points_per_question: 4, total_score: 8, question_count: 2 },
                                { mondai_name: 'Mondai 11: Đọc hiểu dài', mondai_code: 'mondai_11', scoring_mode: 'uniform', points_per_question: 1.2, total_score: 6, question_count: 5 },
                                { mondai_name: 'Mondai 12: Tìm kiếm thông tin', mondai_code: 'mondai_12', scoring_mode: 'uniform', points_per_question: 1.2, total_score: 6, question_count: 5 }
                            ]
                        },
                        {
                            section_code: 'jlpt_choukai',
                            section_name: 'Nghe hiểu',
                            skill_code: 'listening',
                            question_bucket: 'objective',
                            question_count: 31,
                            section_score: 60,
                            duration_minutes: 50,
                            question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'],
                            instructions: 'Nghe hiểu N2.',
                            mondais: [
                                { mondai_name: 'Mondai 1: Nghe hiểu chủ đề', mondai_code: 'mondai_1', scoring_mode: 'uniform', points_per_question: 2.4, total_score: 12, question_count: 5 },
                                { mondai_name: 'Mondai 2: Nghe hiểu điểm', mondai_code: 'mondai_2', scoring_mode: 'uniform', points_per_question: 2, total_score: 12, question_count: 6 },
                                { mondai_name: 'Mondai 3: Nghe hiểu khái quát', mondai_code: 'mondai_3', scoring_mode: 'uniform', points_per_question: 2.4, total_score: 12, question_count: 5 },
                                { mondai_name: 'Mondai 4: Phản xạ nhanh', mondai_code: 'mondai_4', scoring_mode: 'uniform', points_per_question: 1.09, total_score: 12, question_count: 11 },
                                { mondai_name: 'Mondai 5: Nghe hiểu tổng hợp', mondai_code: 'mondai_5', scoring_mode: 'uniform', points_per_question: 3, total_score: 12, question_count: 4 }
                            ]
                        }
                    ];
                }

                if (normalizedLevel === 'n1') {
                    return [
                        {
                            section_code: 'jlpt_knowledge_reading',
                            section_name: 'Kiến thức ngôn ngữ & Đọc hiểu',
                            skill_code: 'reading',
                            question_bucket: 'objective',
                            question_count: 71,
                            section_score: 120,
                            duration_minutes: 110,
                            question_types: ['CHON_MOT', 'CHON_TU_DROP', 'KEO_THA_CHU', 'DOC_DOAN_TRAC_NGHIEM'],
                            instructions: 'Gộp Từ vựng, Ngữ pháp và Đọc hiểu thành một phần chung.',
                            mondais: [
                                { mondai_name: 'Mondai 1: Cách đọc chữ Hán', mondai_code: 'mondai_1', scoring_mode: 'uniform', points_per_question: 1.67, total_score: 10, question_count: 6 },
                                { mondai_name: 'Mondai 2: Tìm từ ngữ cảnh', mondai_code: 'mondai_2', scoring_mode: 'uniform', points_per_question: 1.43, total_score: 10, question_count: 7 },
                                { mondai_name: 'Mondai 3: Đồng nghĩa', mondai_code: 'mondai_3', scoring_mode: 'uniform', points_per_question: 1.67, total_score: 10, question_count: 6 },
                                { mondai_name: 'Mondai 4: Cách dùng từ', mondai_code: 'mondai_4', scoring_mode: 'uniform', points_per_question: 1.67, total_score: 10, question_count: 6 },
                                { mondai_name: 'Mondai 5: Ngữ pháp trong câu', mondai_code: 'mondai_5', scoring_mode: 'uniform', points_per_question: 1.5, total_score: 15, question_count: 10 },
                                { mondai_name: 'Mondai 6: Tổ chức câu', mondai_code: 'mondai_6', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 },
                                { mondai_name: 'Mondai 7: Ngữ pháp đoạn văn', mondai_code: 'mondai_7', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 },
                                { mondai_name: 'Mondai 8: Đọc hiểu ngắn', mondai_code: 'mondai_8', scoring_mode: 'uniform', points_per_question: 2, total_score: 10, question_count: 5 },
                                { mondai_name: 'Mondai 9: Đọc hiểu trung', mondai_code: 'mondai_9', scoring_mode: 'uniform', points_per_question: 1.5, total_score: 15, question_count: 10 },
                                { mondai_name: 'Mondai 10: Đọc hiểu so sánh', mondai_code: 'mondai_10', scoring_mode: 'uniform', points_per_question: 2.667, total_score: 8, question_count: 3 },
                                { mondai_name: 'Mondai 11: Đọc hiểu dài', mondai_code: 'mondai_11', scoring_mode: 'uniform', points_per_question: 1.5, total_score: 6, question_count: 4 },
                                { mondai_name: 'Mondai 12: Tìm kiếm thông tin', mondai_code: 'mondai_12', scoring_mode: 'uniform', points_per_question: 1.5, total_score: 6, question_count: 4 }
                            ]
                        },
                        {
                            section_code: 'jlpt_choukai',
                            section_name: 'Nghe hiểu',
                            skill_code: 'listening',
                            question_bucket: 'objective',
                            question_count: 31,
                            section_score: 60,
                            duration_minutes: 60,
                            question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'],
                            instructions: 'Nghe hiểu N1.',
                            mondais: [
                                { mondai_name: 'Mondai 1: Nghe hiểu chủ đề', mondai_code: 'mondai_1', scoring_mode: 'uniform', points_per_question: 2.4, total_score: 12, question_count: 5 },
                                { mondai_name: 'Mondai 2: Nghe hiểu điểm', mondai_code: 'mondai_2', scoring_mode: 'uniform', points_per_question: 2, total_score: 12, question_count: 6 },
                                { mondai_name: 'Mondai 3: Nghe hiểu khái quát', mondai_code: 'mondai_3', scoring_mode: 'uniform', points_per_question: 2.4, total_score: 12, question_count: 5 },
                                { mondai_name: 'Mondai 4: Phản xạ nhanh', mondai_code: 'mondai_4', scoring_mode: 'uniform', points_per_question: 1.09, total_score: 12, question_count: 11 },
                                { mondai_name: 'Mondai 5: Nghe hiểu tổng hợp', mondai_code: 'mondai_5', scoring_mode: 'uniform', points_per_question: 3, total_score: 12, question_count: 4 }
                            ]
                        }
                    ];
                }
            }

            if (language === 'ko' && framework === 'topik_like') {
                if (normalizedLevel === 'topik1') {
                    return [
                        { section_code: 'topik_listening', section_name: 'TOPIK I - Nghe', skill_code: 'listening', question_bucket: 'objective', question_count: 14, section_score: 5, duration_minutes: 18, question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'], instructions: 'TOPIK I chỉ gồm phần nghe hiểu cơ bản.' },
                        { section_code: 'topik_reading', section_name: 'TOPIK I - Đọc', skill_code: 'reading', question_bucket: 'objective', question_count: 16, section_score: 5, duration_minutes: 22, question_types: ['CHON_MOT', 'NOI', 'KEO_THA_CHU', 'DOC_DOAN_TRAC_NGHIEM'], instructions: 'Đọc hiểu, hoàn thành đoạn và sắp xếp thứ tự câu theo TOPIK I.' }
                    ];
                }

                return [
                    { section_code: 'topik_listening', section_name: 'TOPIK II - Nghe', skill_code: 'listening', question_bucket: 'objective', question_count: 18, section_score: 3, duration_minutes: 20, question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'], instructions: 'Nghe hiểu theo format TOPIK II.' },
                    { section_code: 'topik_writing', section_name: 'TOPIK II - Viết', skill_code: 'writing', question_bucket: 'manual', question_count: 2, section_score: 3, duration_minutes: 25, question_types: ['TL_NGAN', 'TL_DAI'], instructions: 'Viết câu ngắn và đoạn văn theo format TOPIK II.' },
                    { section_code: 'topik_reading', section_name: 'TOPIK II - Đọc', skill_code: 'reading', question_bucket: 'objective', question_count: 18, section_score: 4, duration_minutes: 25, question_types: ['CHON_MOT', 'NOI', 'KEO_THA_CHU', 'DOC_DOAN_TRAC_NGHIEM'], instructions: 'Đọc hiểu, chèn câu và sắp xếp thứ tự câu theo TOPIK II.' }
                ];
            }

            if (language === 'zh' && framework === 'hsk_like') {
                if (['hsk1', 'hsk2'].includes(normalizedLevel)) {
                    return [
                        { section_code: 'hsk_listening', section_name: 'HSK - Nghe', skill_code: 'listening', question_bucket: 'objective', question_count: normalizedLevel === 'hsk1' ? 20 : 35, section_score: 5, duration_minutes: normalizedLevel === 'hsk1' ? 15 : 25, question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'], instructions: 'HSK 1-2 tập trung nghe câu ngắn, hội thoại ngắn và chọn tranh/đáp án.' },
                        { section_code: 'hsk_reading', section_name: 'HSK - Đọc', skill_code: 'reading', question_bucket: 'objective', question_count: normalizedLevel === 'hsk1' ? 20 : 25, section_score: 5, duration_minutes: normalizedLevel === 'hsk1' ? 17 : 22, question_types: ['CHON_MOT', 'NOI', 'DUNG_SAI', 'DOC_DOAN_TRAC_NGHIEM'], instructions: 'HSK 1-2 chỉ gồm đọc hiểu và ghép nối cơ bản.' }
                    ];
                }

                if (['hsk3', 'hsk4'].includes(normalizedLevel)) {
                    return [
                        { section_code: 'hsk_listening', section_name: 'HSK - Nghe', skill_code: 'listening', question_bucket: 'objective', question_count: normalizedLevel === 'hsk3' ? 40 : 45, section_score: 4, duration_minutes: normalizedLevel === 'hsk3' ? 35 : 30, question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'], instructions: 'Nghe hiểu theo format HSK ' + normalizedLevel.replace('hsk', '') + '.' },
                        { section_code: 'hsk_reading', section_name: 'HSK - Đọc', skill_code: 'reading', question_bucket: 'objective', question_count: normalizedLevel === 'hsk3' ? 30 : 40, section_score: 3, duration_minutes: normalizedLevel === 'hsk3' ? 30 : 40, question_types: ['CHON_MOT', 'NOI', 'DUNG_SAI', 'DOC_DOAN_TRAC_NGHIEM'], instructions: 'Đọc hiểu theo format HSK ' + normalizedLevel.replace('hsk', '') + '.' },
                        { section_code: 'hsk_writing', section_name: 'HSK - Viết cấu trúc', skill_code: 'writing', question_bucket: 'objective', question_count: normalizedLevel === 'hsk3' ? 10 : 15, section_score: 3, duration_minutes: normalizedLevel === 'hsk3' ? 15 : 25, question_types: ['KEO_THA_CHU', 'DIEN_KHYET', 'CHON_TU_DROP'], instructions: 'Sắp xếp từ thành câu và điền chữ/điền từ theo format HSK ' + normalizedLevel.replace('hsk', '') + '.' }
                    ];
                }

                return [
                    { section_code: 'hsk_listening', section_name: 'HSK - Nghe', skill_code: 'listening', question_bucket: 'objective', question_count: normalizedLevel === 'hsk6' ? 50 : 45, section_score: 3, duration_minutes: normalizedLevel === 'hsk6' ? 35 : 30, question_types: ['AUDIO_TRAC_NGHIEM', 'CHON_MOT'], instructions: 'Nghe hiểu theo format HSK bậc cao.' },
                    { section_code: 'hsk_reading', section_name: 'HSK - Đọc', skill_code: 'reading', question_bucket: 'objective', question_count: normalizedLevel === 'hsk6' ? 50 : 45, section_score: 3, duration_minutes: normalizedLevel === 'hsk6' ? 50 : 45, question_types: ['CHON_MOT', 'NOI', 'DUNG_SAI', 'DOC_DOAN_TRAC_NGHIEM'], instructions: 'Đọc hiểu theo format HSK bậc cao.' },
                    { section_code: 'hsk_writing', section_name: 'HSK - Viết tự do', skill_code: 'writing', question_bucket: 'manual', question_count: normalizedLevel === 'hsk6' ? 1 : 2, section_score: 4, duration_minutes: normalizedLevel === 'hsk6' ? 45 : 40, question_types: ['VIET_LAI_CAU', 'TL_NGAN', 'TL_DAI'], instructions: 'Viết câu/đoạn hoặc tóm tắt theo format HSK bậc cao.' }
                ];
            }

            return languageMap[framework] || languageMap.internal_standard || [];
        }

        function getSuggestedEditSections() {
            const els = getEditSettingsElements();
            if (!els) return [];

            const mode = els.examMode.value;
            const examType = els.examType.value || 'multiple_choice';
            const language = els.languageCode.value;
            const framework = els.frameworkCode.value;
            const level = els.levelCode.value;

            if (mode === 'basic_quiz') return JSON.parse(JSON.stringify(editSuggestedStructures.basic_quiz));
            if (mode === 'standard_exam') return JSON.parse(JSON.stringify(editSuggestedStructures.standard_exam[examType] || editSuggestedStructures.standard_exam.mixed));

            if (mode === 'language_exam') {
                return JSON.parse(JSON.stringify(getEditLanguageSuggestedSections(language, framework, level)));
            }

            return editSectionState.length ? JSON.parse(JSON.stringify(editSectionState)) : [];
        }

        function validateEditLanguageExamConfig() {
            const els = getEditSettingsElements();
            if (!els || els.examMode.value !== 'language_exam') {
                return { ok: true, message: '' };
            }

            if (!els.languageCode.value) {
                return { ok: false, message: 'Vui lòng chọn ngôn ngữ thi.' };
            }

            if (!els.frameworkCode.value) {
                return { ok: false, message: 'Vui lòng chọn khung đề.' };
            }

            if (!els.levelCode.value) {
                return { ok: false, message: 'Vui lòng chọn cấp độ / profile đề.' };
            }

            const levelRules = editLanguageFrameworkLevelRules[els.languageCode.value] || {};
            const requiredLevels = levelRules[els.frameworkCode.value] || [];

            if (requiredLevels.length > 0 && !requiredLevels.includes(els.levelCode.value)) {
                return { ok: false, message: 'Cấp độ / profile hiện không phù hợp với khung đề ngôn ngữ đã chọn.' };
            }

            if (els.structureMode.value === 'template' && els.frameworkCode.value !== 'custom') {
                const expectedCodes = getSuggestedEditSections()
                    .map((section) => String(section.section_code || '').trim())
                    .filter(Boolean)
                    .sort();
                const actualCodes = editSectionState
                    .map((section) => String(section.section_code || '').trim())
                    .filter(Boolean)
                    .sort();
                const missingCodes = expectedCodes.filter((code) => !actualCodes.includes(code));
                const extraCodes = actualCodes.filter((code) => !expectedCodes.includes(code));

                if (missingCodes.length > 0 || extraCodes.length > 0) {
                    let message = 'Khung phần thi hiện chưa khớp với mẫu đề ngôn ngữ đã chọn.';
                    if (missingCodes.length > 0) message += ' Thiếu: ' + missingCodes.join(', ') + '.';
                    if (extraCodes.length > 0) message += ' Dư: ' + extraCodes.join(', ') + '.';
                    return { ok: false, message };
                }
            }

            return { ok: true, message: '' };
        }

        window.loadSuggestedEditSections = function () {
            const els = getEditSettingsElements();

            if (!els) return;

            const suggested = getSuggestedEditSections();

            editSectionState = suggested.map((section, index) => ({
                section_code: section.section_code || ('section_' + (index + 1)),
                section_name: section.section_name || ('Phần ' + (index + 1)),
                skill_code: section.skill_code || 'general',
                question_bucket: section.question_bucket || 'objective',
                question_count: section.question_count || 1,
                pass_question_count: section.pass_question_count || 0,
                section_score: section.section_score || 1,
                correct_points: (section.correct_points !== undefined && section.correct_points !== null) ? section.correct_points : '',
                wrong_points: (section.wrong_points !== undefined && section.wrong_points !== null) ? section.wrong_points : 0,
                duration_minutes: section.duration_minutes || '',
                language_code: section.language_code || els.languageCode.value || '',
                question_types: editNormalizeTypes(section.question_types || []),
                instructions: section.instructions || '',
                selection_rules: section.selection_rules || null,
                mondais: section.mondais || []
            }));

            renderEditSections();
        };

        window.addEditSectionRow = function () {
            const languageInput = document.getElementById('edit_language_code');
            editSectionState.push({
                section_code: 'section_' + (editSectionState.length + 1),
                section_name: 'Phần ' + (editSectionState.length + 1),
                skill_code: 'general',
                question_bucket: 'objective',
                question_count: 1,
                pass_question_count: 0,
                section_score: 1,
                correct_points: '',
                wrong_points: 0,
                duration_minutes: '',
                language_code: languageInput ? (languageInput.value || '') : '',
                question_types: ['CHON_MOT'],
                instructions: '',
                selection_rules: null,
                mondais: []
            });
            renderEditSections();
        };

        window.removeEditSectionRow = function (index) {
            editSectionState.splice(index, 1);
            renderEditSections();
        };

        window.updateEditSectionField = function (index, field, value) {
            if (!editSectionState[index]) return;

            if (field === 'question_types') {
                editSectionState[index][field] = editNormalizeTypes(value);
            } else if (field === 'question_bucket') {
                editSectionState[index][field] = value;
                editSectionState[index].question_types = sanitizeEditQuestionTypesForBucket(value, editSectionState[index].question_types || []);

                if (value !== 'objective') {
                    editSectionState[index].pass_question_count = 0;
                }
            } else if (field === 'skill_code') {
                editSectionState[index][field] = value;

                if (['speaking', 'writing'].includes(value)) {
                    editSectionState[index].question_bucket = 'manual';
                    editSectionState[index].question_types = sanitizeEditQuestionTypesForBucket('manual', editSectionState[index].question_types || []);
                    editSectionState[index].pass_question_count = 0;
                }
            } else if (field === 'pass_question_count') {
                const maxQuestions = parseInt(editSectionState[index].question_count, 10) || 0;
                editSectionState[index][field] = value === '' ? 0 : Math.max(0, Math.min(maxQuestions, parseInt(value, 10) || 0));
            } else if (field === 'correct_points') {
                const pts = value === '' ? '' : Math.max(0, parseFloat(value) || 0);
                editSectionState[index].correct_points = pts;
                const count = parseInt(editSectionState[index].question_count, 10) || 0;

                if (pts !== '' && pts >= 0 && count > 0 && (editSectionState[index].question_bucket || 'objective') !== 'manual') {
                    editSectionState[index].section_score = Math.round((pts * count) * 100) / 100;
                }

                const globalCorrectElem = document.getElementById('edit_correct_points');

                if (globalCorrectElem && pts !== '') {
                    globalCorrectElem.value = pts;
                    globalCorrectElem.dataset.userTouched = '1';
                }
            } else if (field === 'wrong_points') {
                const wrongPts = value === '' ? 0 : Math.max(0, parseFloat(value) || 0);
                editSectionState[index].wrong_points = wrongPts;
                const globalWrongElem = document.getElementById('edit_wrong_points');

                if (globalWrongElem) {
                    globalWrongElem.value = wrongPts;
                }
            } else if (field === 'section_score') {
                const score = value === '' ? '' : Math.max(0, parseFloat(value) || 0);
                editSectionState[index].section_score = score;
                const count = parseInt(editSectionState[index].question_count, 10) || 0;

                if (score !== '' && count > 0) {
                    editSectionState[index].correct_points = Math.round(((score / count) + Number.EPSILON) * 100) / 100;
                }
            } else if (['question_count', 'duration_minutes'].includes(field)) {
                editSectionState[index][field] = value === '' ? '' : Math.max(0, parseInt(value, 10) || 0);

                if (field === 'question_count') {
                    const count = parseInt(editSectionState[index].question_count, 10) || 0;
                    editSectionState[index].pass_question_count = Math.min(
                        parseInt(editSectionState[index].pass_question_count, 10) || 0,
                        count
                    );
                    const customCorrect = parseFloat(editSectionState[index].correct_points);

                    if (!isNaN(customCorrect) && customCorrect >= 0 && (editSectionState[index].question_bucket || 'objective') !== 'manual') {
                        editSectionState[index].section_score = Math.round((customCorrect * count) * 100) / 100;
                    } else if (count > 0 && parseFloat(editSectionState[index].section_score) > 0) {
                        editSectionState[index].correct_points = Math.round(((parseFloat(editSectionState[index].section_score) / count) + Number.EPSILON) * 100) / 100;
                    }
                }
            } else {
                editSectionState[index][field] = value;
            }

            renderEditSections();
        };

        function validateEditPassThresholdConfig() {
            const els = getEditSettingsElements();

            if (!els) {
                return { ok: true, message: '' };
            }

            const totalScore = parseFloat(els.totalScore?.value || 0) || 0;
            const passPoints = parseFloat(els.passPoints?.value || 0) || 0;
            const isJlpt = els.examMode.value === 'language_exam'
                && els.languageCode.value === 'ja'
                && isEditStandardFramework(els.frameworkCode.value);

            if (isJlpt) {
                const level = String(els.levelCode.value || '').toLowerCase();
                const expectedPassPoints = editJlptPassPoints[level];

                const standardTotal = getEditStandardTotalScore(els.frameworkCode.value);
                const examFamily = els.frameworkCode.value === editJftFrameworkCode ? 'JFT' : 'JLPT';

                if (Math.abs(totalScore - standardTotal) > 0.01) {
                    return {
                        ok: false,
                        message: 'Tổng điểm thi ' + examFamily + ' bắt buộc phải là ' + standardTotal + ' điểm.'
                    };
                }

                if (expectedPassPoints && Math.abs(passPoints - expectedPassPoints) > 0.01) {
                    return {
                        ok: false,
                        message: 'Điểm đỗ ' + examFamily + ' phải là ' + expectedPassPoints + '/' + standardTotal + '.'
                    };
                }
            }

            if (passPoints > totalScore) {
                return {
                    ok: false,
                    message: 'Điểm đạt của toàn đề không được lớn hơn tổng điểm bài thi.'
                };
            }

            for (let i = 0; i < editSectionState.length; i++) {
                const section = editSectionState[i];
                const questionCount = parseInt(section.question_count, 10) || 0;
                const passQuestionCount = parseInt(section.pass_question_count, 10) || 0;

                if ((section.question_bucket || 'objective') === 'objective' && passQuestionCount > questionCount) {
                    return {
                        ok: false,
                        message: 'Phần "' + (section.section_name || ('Phần ' + (i + 1))) + '" đang yêu cầu số câu đạt lớn hơn tổng số câu.'
                    };
                }
            }

            return { ok: true, message: '' };
        }

        const editSelectionSourceFieldTimers = {};

        window.queueEditSelectionSourceFieldUpdate = function (sectionIndex, sourceIndex, field, value) {
            const timerKey = `${sectionIndex}:${sourceIndex}:${field}`;

            if (editSelectionSourceFieldTimers[timerKey]) {
                clearTimeout(editSelectionSourceFieldTimers[timerKey]);
            }

            editSelectionSourceFieldTimers[timerKey] = setTimeout(() => {
                window.updateEditSelectionSourceField(sectionIndex, sourceIndex, field, value);
                delete editSelectionSourceFieldTimers[timerKey];
            }, 250);
        };

        window.addEditSelectionSource = function (sectionIndex, mondaiId = null) {
            markRandomSourceDirty();
            if (!editSectionState[sectionIndex]) return;

            const rules = editSectionState[sectionIndex].selection_rules || {};
            rules.sources = Array.isArray(rules.sources) ? rules.sources : [];
            const normalizedMondaiId = Math.max(0, parseInt(mondaiId || 0, 10) || 0);
            const mondai = normalizedMondaiId > 0 && Array.isArray(editSectionState[sectionIndex].mondais)
                ? editSectionState[sectionIndex].mondais.find((item) => Math.max(0, parseInt(item?.id || 0, 10) || 0) === normalizedMondaiId)
                : null;
            const currentMondaiTotal = normalizedMondaiId > 0
                ? rules.sources.reduce((sum, source) => {
                    const sourceMondaiId = Math.max(0, parseInt(source?.mondai_id || 0, 10) || 0);

                    if (sourceMondaiId !== normalizedMondaiId) {
                        return sum;
                    }

                    return sum + Math.max(0, parseInt(source?.requested_total || source?.count || 0, 10) || 0);
                }, 0)
                : 0;
            const mondaiQuestionCount = Math.max(0, parseInt(mondai?.question_count || 0, 10) || 0);
            const defaultCount = mondai
                ? Math.max(0, mondaiQuestionCount - currentMondaiTotal)
                : 0;
            const distribution = splitCountsByDifficultyProfile(defaultCount, resolveDifficultyProfileForAutoSplit(editSectionState[sectionIndex]));

            rules.sources.push({
                type: 'category',
                category_id: '',
                group_id: 0,
                group_name: null,
                mondai_id: normalizedMondaiId,
                mondai_code: mondai?.mondai_code || null,
                mondai_name: mondai?.mondai_name || null,
                mondai_instructions: mondai?.instructions || null,
                mondai_question_count: mondaiQuestionCount,
                mondai_points_per_question: mondai?.points_per_question || null,
                count: 0,
                requested_total: 0,
                difficulty_quota: {
                    de: distribution.easy,
                    trung_binh: distribution.medium,
                    kho: distribution.hard,
                },
            });
            const insertedIndex = rules.sources.length - 1;
            rules.sources[insertedIndex].count = defaultCount;
            rules.sources[insertedIndex].requested_total = defaultCount;
            editSectionState[sectionIndex].selection_rules = rules;
            syncSectionQuotaFromSources(sectionIndex);
            syncEditSectionsToHidden();
            renderRandomSectionStructureBoard();
        };

        window.removeEditSelectionSource = function (sectionIndex, sourceIndex) {
            if (!editSectionState[sectionIndex]) return;

            const rules = editSectionState[sectionIndex].selection_rules || {};
            rules.sources = Array.isArray(rules.sources) ? rules.sources : [];
            rules.sources.splice(sourceIndex, 1);
            markRandomSourceDirty();
            editSectionState[sectionIndex].selection_rules = rules;
            syncSectionQuotaFromSources(sectionIndex);
            syncEditSectionsToHidden();
            renderRandomSectionStructureBoard();
        };

        window.updateEditSelectionSourceField = function (sectionIndex, sourceIndex, field, value) {
            if (!editSectionState[sectionIndex]) return;

            const timerKey = `${sectionIndex}:${sourceIndex}:${field}`;
            if (editSelectionSourceFieldTimers[timerKey]) {
                clearTimeout(editSelectionSourceFieldTimers[timerKey]);
                delete editSelectionSourceFieldTimers[timerKey];
            }

            const rules = editSectionState[sectionIndex].selection_rules || {};
            rules.sources = Array.isArray(rules.sources) ? rules.sources : [];

            if (!rules.sources[sourceIndex]) return;

            rules.sources[sourceIndex][field] = field === 'count'
                ? Math.max(0, parseInt(value, 10) || 0)
                : value;

            if (field === 'count') {
                rules.sources[sourceIndex].requested_total = rules.sources[sourceIndex][field];
                const customProfile = resolveDifficultyProfileForAutoSplit(editSectionState[sectionIndex]);
                const distribution = splitCountsByDifficultyProfile(rules.sources[sourceIndex][field], customProfile);

                rules.sources[sourceIndex].difficulty_quota = {
                    de: distribution.easy,
                    trung_binh: distribution.medium,
                    kho: distribution.hard,
                };
            }

            editSectionState[sectionIndex].selection_rules = rules;
            syncSectionQuotaFromSources(sectionIndex);
            markRandomSourceDirty();
            syncEditSectionsToHidden();
            renderRandomSectionStructureBoard();
        };

        window.updateEditSelectionDifficultyQuota = function (sectionIndex, sourceIndex, level, value) {
            if (!editSectionState[sectionIndex]) return;

            const rules = editSectionState[sectionIndex].selection_rules || {};
            rules.sources = Array.isArray(rules.sources) ? rules.sources : [];
            if (!rules.sources[sourceIndex]) return;

            const quota = rules.sources[sourceIndex].difficulty_quota || {};
            quota[level] = Math.max(0, parseInt(value, 10) || 0);
            rules.sources[sourceIndex].difficulty_quota = quota;
            editSectionState[sectionIndex].selection_rules = rules;
            syncSectionQuotaFromSources(sectionIndex);
            markRandomSourceDirty();
            syncEditSectionsToHidden();
            renderRandomSectionStructureBoard();
        };

        window.updateEditSelectionRule = function (sectionIndex, field, value) {
            if (!editSectionState[sectionIndex]) return;

            const rules = editSectionState[sectionIndex].selection_rules || {};
            rules[field] = value;
            editSectionState[sectionIndex].selection_rules = rules;
            markRandomSourceDirty();
            syncEditSectionsToHidden();
        };

        window.toggleEditSectionQuestionType = function (index, questionType, checked) {
            if (!editSectionState[index]) return;

            markRandomSourceDirty();

            const bucket = editSectionState[index].question_bucket || 'objective';
            const nextTypes = sanitizeEditQuestionTypesForBucket(bucket, editSectionState[index].question_types || []);
            const exists = nextTypes.includes(questionType);

            if (checked && !exists) nextTypes.push(questionType);

            if (!checked && exists) editSectionState[index].question_types = sanitizeEditQuestionTypesForBucket(bucket, nextTypes.filter(type => type !== questionType));
            else editSectionState[index].question_types = sanitizeEditQuestionTypesForBucket(bucket, nextTypes);

            renderEditSections();
        };

        function initEditExamStructure() {
            const els = getEditSettingsElements();
            if (!els) return;

            els.frameworkCode.dataset.current = els.frameworkCode.value || initialEditMeta.frameworkCode || '';
            els.levelCode.dataset.current = els.levelCode.value || initialEditMeta.levelCode || '';
            syncEditLanguageMetaUI();
            updateEditFormLocks();
            syncEditSectionLanguageCodes();
            renderEditSections();

            els.examType.addEventListener('change', function () {
                if (isEditLanguageExamStandardStructure()) return;
                updateEditFormLocks();
            });

            els.examMode.addEventListener('change', function () {
                syncEditLanguageMetaUI();
                syncEditSectionLanguageCodes();

                if (els.structureMode.value === 'template') {
                    loadSuggestedEditSections();
                    return;
                }

                renderEditSections();
            });

            els.structureMode.addEventListener('change', function () {
                if (this.value === 'template') loadSuggestedEditSections();
            });

            els.languageCode.addEventListener('change', function () {
                syncEditLanguageMetaUI();
                syncEditSectionLanguageCodes();

                if (els.structureMode.value === 'template') {
                    loadSuggestedEditSections();
                    return;
                }

                renderEditSections();
            });

            els.frameworkCode.addEventListener('change', function () {
                this.dataset.current = this.value || '';
                syncEditJftLevelSelection(els);

                if (els.examMode.value === 'language_exam' && els.structureMode.value === 'template') {
                    loadSuggestedEditSections();
                    return;
                }

                syncEditJlptStandardScoreFields();
                renderEditPassThresholdPreview();
            });

            els.levelCode.addEventListener('change', function () {
                this.dataset.current = this.value || '';

                if (els.examMode.value === 'language_exam' && els.structureMode.value === 'template') {
                    loadSuggestedEditSections();
                    return;
                }

                syncEditJlptStandardScoreFields();
                renderEditPassThresholdPreview();
            });

            if (els.passPoints) {
                els.passPoints.addEventListener('input', renderEditPassThresholdPreview);
            }

            if (els.totalScore) {
                els.totalScore.addEventListener('input', renderEditPassThresholdPreview);
            }

            els.form.addEventListener('submit', function (event) {
                syncEditSectionLanguageCodes();
                syncEditSectionsToHidden();
                const thresholdValidation = validateEditPassThresholdConfig();
                const validation = thresholdValidation.ok ? validateEditLanguageExamConfig() : thresholdValidation;

                if (!validation.ok) {
                    event.preventDefault();
                    showExamNotice(validation.message, 'error', 'settings');
                } else {
                    els.examMode.disabled = false;
                    els.structureMode.disabled = false;
                    els.examType.disabled = false;
                    els.languageCode.disabled = false;
                    els.frameworkCode.disabled = false;
                    els.levelCode.disabled = false;
                }
            });
        }

        let settingsPreviousOverflow = null;
        let settingsPreviousFocus = null;
        let settingsPreviousWizardDirty = false;
        let settingsInitialSnapshot = null;
        let settingsInitialFields = [];
        let settingsInitialSections = null;

        function getSettingsFormSnapshot() {
            const form = document.getElementById('examSettingsForm');
            if (!form) return '';

            return JSON.stringify({
                fields: Array.from(new FormData(form), ([name, value]) => [name, value]),
                sections: editSectionState
            });
        }

        function toggleSettingsPanel(forceState = null) {
            const settingsBox = document.getElementById('settings_form');
            if (!settingsBox) return;
            const editButton = document.getElementById('editExamSettingsButton');
            const isOpen = getComputedStyle(settingsBox).display !== 'none';
            const shouldOpen = forceState === null ? !isOpen : forceState;

            if (shouldOpen === isOpen) return;

            settingsBox.style.setProperty('display', shouldOpen ? 'flex' : 'none', 'important');
            settingsBox.setAttribute('aria-hidden', shouldOpen ? 'false' : 'true');
            if (editButton) editButton.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');

            if (shouldOpen) {
                settingsPreviousFocus = document.activeElement;
                settingsPreviousOverflow = document.body.style.overflow;
                settingsPreviousWizardDirty = !!window.__examWizardDirty;
                settingsInitialSnapshot = getSettingsFormSnapshot();
                settingsInitialFields = Array.from(document.getElementById('examSettingsForm').elements)
                    .filter((field) => field.matches('input, select, textarea'))
                    .map((field) => ({ field, value: field.value, checked: field.checked }));
                settingsInitialSections = JSON.stringify(editSectionState);
                document.body.style.overflow = 'hidden';
                settingsBox.querySelector('.center-form-modal-close')?.focus();
            } else {
                document.body.style.overflow = settingsPreviousOverflow ?? '';
                settingsPreviousFocus?.focus();
                settingsPreviousFocus = null;
                settingsInitialSnapshot = null;
                settingsInitialFields = [];
                settingsInitialSections = null;
            }
        }

        async function closeSettingsPanel() {
            const settingsBox = document.getElementById('settings_form');
            if (!settingsBox || settingsBox.style.display === 'none') return;

            if (settingsInitialSnapshot !== null && getSettingsFormSnapshot() !== settingsInitialSnapshot) {
                const discard = await window.centerConfirmModal('examUnsavedConfirm', {
                    message: 'Các thay đổi trong thiết lập đề thi chưa được cập nhật. Bạn có muốn bỏ các thay đổi này không?'
                });
                if (!discard) return;

                if (settingsInitialSections !== null) {
                    editSectionState = JSON.parse(settingsInitialSections);
                }
                settingsInitialFields.forEach(({ field, value, checked }) => {
                    if (!field.isConnected) return;
                    if (field.type === 'checkbox' || field.type === 'radio') field.checked = checked;
                    else if (field.type !== 'file') field.value = value;
                });
                renderEditSections();
                syncEditSectionsToHidden();
                const frameworkCode = document.getElementById('edit_framework_code');
                const levelCode = document.getElementById('edit_level_code');
                if (frameworkCode) frameworkCode.dataset.current = frameworkCode.value;
                if (levelCode) levelCode.dataset.current = levelCode.value;
                syncEditLanguageMetaUI();
                updateEditFormLocks();
                syncEditAudienceModeByExamKind();
                renderEditPassThresholdPreview();
            }

            window.__examWizardDirty = settingsPreviousWizardDirty;
            toggleSettingsPanel(false);
        }

        document.addEventListener('keydown', function (event) {
            const settingsBox = document.getElementById('settings_form');
            if (!settingsBox || settingsBox.style.display === 'none') return;
            if (document.querySelector('.center-confirm-modal-overlay.is-open')) return;

            if (event.key === 'Escape') {
                event.preventDefault();
                event.stopImmediatePropagation();
                closeSettingsPanel();
                return;
            }

            if (event.key !== 'Tab') return;
            const focusable = Array.from(settingsBox.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'))
                .filter((element) => !element.disabled && element.getClientRects().length > 0);
            if (!focusable.length) return;

            const first = focusable[0];
            const last = focusable[focusable.length - 1];
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }, true);

        function submitRandomSectionStructureBoard() {
            const settingsForm = document.getElementById('examSettingsForm');

            if (!settingsForm) {
                return;
            }

            const randomSections = editSectionState.filter((section) => String(section?.section_code || '').trim() !== '');
            const issues = randomSections.flatMap((section) => validateRandomSectionConfig(section).issues || []);

            if (issues.length > 0) {
                showExamNotice('Chưa thể lưu cấu hình nguồn: ' + issues.join(' · '), 'error', 'settings');
                return;
            }

            syncEditSectionLanguageCodes();
            syncEditSectionsToHidden();
            clearRandomSourceDirty();
            settingsForm.requestSubmit();
        }

        function getRandomSectionConfiguredSourceTotal(section) {
            const rules = section?.selection_rules || {};
            const sources = Array.isArray(rules.sources) ? rules.sources : [];

            return sources.reduce((sum, source) => {
                const requestedTotal = Math.max(0, Number(source?.requested_total || source?.count || 0));

                if (requestedTotal > 0) {
                    return sum + requestedTotal;
                }

                const quota = source?.difficulty_quota || {};

                return sum
                    + Math.max(0, Number(quota.de || 0))
                    + Math.max(0, Number(quota.trung_binh || 0))
                    + Math.max(0, Number(quota.kho || 0));
            }, 0);
        }

        function getRandomSectionLiveCurrentCount(section) {
            const configuredSourceTotal = getRandomSectionConfiguredSourceTotal(section);

            if (configuredSourceTotal > 0) {
                return configuredSourceTotal;
            }

            const sectionCode = String(section?.section_code || '').trim();
            const auditSections = Array.isArray(examStructureAudit?.sections) ? examStructureAudit.sections : [];
            const matchedSection = auditSections.find((item) => String(item?.section_code || '').trim() === sectionCode);

            return Math.max(0, Number(matchedSection?.current_count || 0));
        }

        function getLiveRandomStructureAudit() {
            const objectiveSections = editSectionState.filter((section) => (section.question_bucket || 'objective') === 'objective');
            const manualSections = editSectionState.filter((section) => (section.question_bucket || 'objective') === 'manual');
            const objectiveConfigured = objectiveSections.reduce((sum, section) => sum + Math.max(0, Number(section.question_count || 0)), 0);
            const manualConfigured = manualSections.reduce((sum, section) => sum + Math.max(0, Number(section.question_count || 0)), 0);
            const objectiveCurrent = objectiveSections.reduce((sum, section) => sum + getRandomSectionLiveCurrentCount(section), 0);
            const manualCurrent = manualSections.reduce((sum, section) => sum + getRandomSectionLiveCurrentCount(section), 0);
            const configuredTotal = objectiveConfigured + manualConfigured;
            const currentTotal = objectiveCurrent + manualCurrent;
            const missingTotal = Math.max(configuredTotal - currentTotal, 0);
            const extraTotal = Math.max(currentTotal - configuredTotal, 0);
            const issues = editSectionState
                .filter((section) => String(section?.section_code || '').trim() !== '')
                .flatMap((section) => validateRandomSectionConfig(section).issues || []);
            const isExactMatch = issues.length === 0 && missingTotal === 0 && extraTotal === 0;

            return {
                configuredTotal,
                currentTotal,
                missingTotal,
                extraTotal,
                isExactMatch,
            };
        }

        function syncRandomExamProgressUI() {
            if (!editIsRandomPerStudent) {
                return;
            }

            const liveAudit = getLiveRandomStructureAudit();
            const progressPercent = liveAudit.configuredTotal > 0
                ? Math.min(100, Math.round((liveAudit.currentTotal / liveAudit.configuredTotal) * 100))
                : (liveAudit.currentTotal > 0 ? 100 : 0);
            const progressText = document.getElementById('examStructureProgressText');
            const progressBar = document.getElementById('examStructureProgressBar');
            const finishButton = document.getElementById('finishQuestionStepButton');
            const summaryText = document.getElementById('wizardQuestionSummaryText');

            if (progressText) {
                progressText.textContent = `${liveAudit.currentTotal}/${liveAudit.configuredTotal} câu · ${progressPercent}%`;
            }

            if (progressBar) {
                progressBar.style.width = `${progressPercent}%`;
            }

            if (summaryText) {
                let message = `${liveAudit.currentTotal}/${liveAudit.configuredTotal} câu đã được thêm vào đề. `;

                if (liveAudit.isExactMatch) {
                    message += 'Đề thi đã đủ đúng số câu theo cấu hình hiện tại.';
                } else if (liveAudit.missingTotal > 0) {
                    message += `Hiện vẫn còn thiếu ${liveAudit.missingTotal} câu so với cấu hình.`;
                } else if (liveAudit.extraTotal > 0) {
                    message += `Hiện đang dư ${liveAudit.extraTotal} câu so với cấu hình.`;
                } else {
                    message += 'Cấu trúc số câu hiện chưa khớp, vui lòng rà soát lại phần thi.';
                }

                summaryText.textContent = message;
            }

            if (finishButton) {
                finishButton.disabled = !liveAudit.isExactMatch;
            }
        }

        function openSectionConfigEditor(sectionCode) {
            toggleSettingsPanel(true);

            window.setTimeout(() => {
                const target = document.querySelector(`[data-section-editor-code="${String(sectionCode || '').replace(/"/g, '\\"')}"]`);

                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    target.style.boxShadow = '0 0 0 3px rgba(37,99,235,.18)';
                    window.setTimeout(() => {
                        target.style.boxShadow = '';
                    }, 1800);
                }
            }, 120);
        }

        function focusExamSurface(surface) {
            const targetMap = {
                structure: 'examStructureBoard',
                settings: 'examSettingsBoard',
                questions: 'examQuestionBoard',
                import: 'import_tabs_container',
                finish: 'examFinishBoard',
            };

            if (surface === 'import' && hasStructuredSections && !activeTargetSection.code) {
                openTargetSectionGuide();
                return;
            }

            if (surface === 'import') {
                toggleImportSources(true);
            }

            const resolvedSurface = surface === 'structure' && !document.getElementById(targetMap.structure)
                ? 'settings'
                : surface;
            const targetId = targetMap[resolvedSurface];
            const target = targetId ? document.getElementById(targetId) : null;

            if (!target) {
                return;
            }

            window.setTimeout(() => {
                const previousBoxShadow = target.style.boxShadow;
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                target.style.boxShadow = '0 0 0 3px rgba(37,99,235,.16)';
                window.setTimeout(() => {
                    target.style.boxShadow = previousBoxShadow;
                }, 1400);
            }, resolvedSurface === 'import' ? 120 : 0);
        }

        function toggleImportSources(forceOpen = null) {
            const container = document.getElementById('import_tabs_container');
            if (!container) return;
            const shouldOpen = forceOpen === null ? !container.classList.contains('is-open') : forceOpen;
            container.classList.toggle('is-open', shouldOpen);
            if (shouldOpen) container.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        const hasStructuredSections = @json(isset($sections) && count($sections) > 0);

        let activeTargetSection = {
            code: '',
            name: '',
            bucket: '',
            types: '',
        };

        function openTargetSectionGuide() {
            const sectionBlock = document.querySelector('[data-section-card]');

            if (sectionBlock) {
                sectionBlock.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }

        function hasSelectedTargetSection(explicitSectionCode = '') {
            if (!hasStructuredSections) {
                return true;
            }

            return !!(String(explicitSectionCode || '').trim() || activeTargetSection.code);
        }

        function ensureTargetSectionReady(actionLabel = 'thao tác này', explicitSectionCode = '') {
            if (hasSelectedTargetSection(explicitSectionCode)) {
                return true;
            }

            openTargetSectionGuide();
            showExamNotice('Vui lòng tick phần thi muốn thêm câu hỏi trước khi ' + actionLabel + '.', 'warning');
            return false;
        }

        function syncTargetSectionInputs() {
            document.querySelectorAll('.js-target-section-input').forEach((input) => {
                input.value = activeTargetSection.code || '';
            });
        }

        let activeTargetMondaiId = null;

        function getTargetMondaiState(mondaiId = activeTargetMondaiId) {
            const normalizedId = mondaiId ? parseInt(mondaiId, 10) : 0;

            if (!normalizedId) {
                return null;
            }

            const rules = typeof structuredSectionRules !== 'undefined' ? structuredSectionRules : [];
            let selectedMondai = null;

            rules.forEach((section) => {
                (section.mondais || []).forEach((mondai) => {
                    if (parseInt(mondai.id || 0, 10) === normalizedId) {
                        selectedMondai = mondai;
                    }
                });
            });

            if (!selectedMondai) {
                return null;
            }

            const requiredCount = Math.max(0, parseInt(selectedMondai.question_count || 0, 10) || 0);
            const currentCount = Math.max(0, parseInt(mondaiImportCounts?.[normalizedId] || mondaiImportCounts?.[String(normalizedId)] || 0, 10) || 0);

            return {
                id: normalizedId,
                name: selectedMondai.mondai_name || 'Mondai',
                requiredCount,
                currentCount,
                remainingCount: Math.max(0, requiredCount - currentCount),
            };
        }

        function syncImportRequestCountsFromMondai() {
            const state = getTargetMondaiState();
            const countInputs = [
                document.getElementById('randomImportCountInput'),
                document.getElementById('catAutoTotalInput'),
                document.getElementById('catManualTotalInput'),
            ].filter(Boolean);

            if (!state) {
                countInputs.forEach((input) => {
                    input.removeAttribute('data-mondai-limit');
                    input.setCustomValidity('');
                });
                syncCategoryRequestMeta();
                return;
            }

            countInputs.forEach((input) => {
                input.max = state.remainingCount;
                input.dataset.mondaiLimit = String(state.remainingCount);
                if (input.id === 'randomImportCountInput') {
                    input.value = state.remainingCount;
                }
            });

            syncCategoryRequestMeta();
        }

        function syncTargetMondaiInputs(val) {
            activeTargetMondaiId = val ? parseInt(val, 10) : null;
            document.querySelectorAll('.js-target-mondai-input').forEach((input) => {
                input.value = val || '';
            });
            const fMondaiId = document.getElementById('fMondaiId');
            if (fMondaiId) {
                fMondaiId.value = val || '';
            }
            syncImportRequestCountsFromMondai();
        }

        function getActiveTargetSectionRule() {
            const code = String(activeTargetSection.code || '').trim();

            if (!code) {
                return null;
            }

            return structuredSectionRuleMap[code] || null;
        }

        function getTargetSectionRequestedCount() {
            const sectionRule = getActiveTargetSectionRule();

            if (!sectionRule) {
                return 0;
            }

            return Math.max(0, parseInt(sectionRule.question_count || 0, 10) || 0);
        }

        function renderTargetSectionState() {
            const bar = document.getElementById('targetSectionBar');
            const text = document.getElementById('targetSectionText');
            const meta = document.getElementById('targetSectionMeta');
            const actionBoard = document.getElementById('examActionBoard');
            const actionHint = document.getElementById('examActionHint');

            if (actionBoard) {
                actionBoard.querySelectorAll('[data-requires-section-selection]').forEach((button) => {
                    button.disabled = hasStructuredSections && !activeTargetSection.code;
                });
            }

            if (actionHint) {
                actionHint.textContent = hasStructuredSections && !activeTargetSection.code
                    ? 'Tick phần thi ở trên để bắt đầu.'
                    : activeTargetSection.name
                        ? 'Đang thêm vào: ' + activeTargetSection.name + '. Chọn cách thêm câu hỏi bên phải.'
                        : 'Tạo câu hỏi mới hoặc lấy từ nguồn có sẵn.';
            }

            document.querySelectorAll('[data-section-card]').forEach((card) => {
                const isActive = (card.dataset.sectionCode || '') === (activeTargetSection.code || '');
                card.classList.toggle('is-active', isActive);
                const checkbox = card.querySelector('.ex-section-choice');
                if (checkbox) checkbox.checked = isActive;
            });

            if (!bar || !text || !meta) {
                syncTargetSectionInputs();
                return;
            }

            if (!activeTargetSection.code) {
                bar.classList.remove('is-active');
                bar.classList.toggle('is-empty', hasStructuredSections);
                text.textContent = hasStructuredSections ? 'Chưa chọn phần thi' : '';
                meta.textContent = hasStructuredSections
                    ? 'Tick phần thi ở trên để câu hỏi được thêm đúng vào phần đó.'
                    : '';
                syncTargetSectionInputs();
                return;
            }

            bar.classList.add('is-active');
            bar.classList.remove('is-empty');
            text.textContent = activeTargetSection.name || activeTargetSection.code;
            meta.textContent = [
                activeTargetSection.code ? ('Mã phần thi: ' + activeTargetSection.code) : '',
                activeTargetSection.bucket ? ('Nhóm: ' + editBucketLabel(activeTargetSection.bucket)) : '',
                activeTargetSection.types ? ('Loại câu hỏi: ' + activeTargetSection.types) : '',
            ].filter(Boolean).join(' · ');
            syncTargetSectionInputs();
        }

        function selectTargetSectionFromCard(card) {
            if (!card) return;
            selectTargetSection(card.dataset.sectionCode, card.dataset.sectionName, card.dataset.sectionBucket, card.dataset.sectionTypes);
        }

        function selectTargetSection(sectionCode, sectionName, bucket = '', types = '', targetMondaiId = null) {
            activeTargetSection = {
                code: sectionCode || '',
                name: sectionName || sectionCode || '',
                bucket: bucket || '',
                types: types || '',
            };

            renderTargetSectionState();

            const sectionField = document.getElementById('fSectionCode');

            if (sectionField) {
                sectionField.value = sectionCode || '';
            }

            const wrapper = document.getElementById('targetMondaiWrapper');
            const select = document.getElementById('targetMondaiSelect');
            if (wrapper && select) {
                select.innerHTML = '<option value="">-- Tự động phân bổ --</option>';
                const rules = typeof structuredSectionRules !== 'undefined' ? structuredSectionRules : [];
                const rule = rules.find(r => r.section_code === sectionCode);
                if (rule && rule.mondais && rule.mondais.length > 0) {
                    rule.mondais.forEach(m => {
                        const opt = document.createElement('option');
                        const state = getTargetMondaiState(m.id);
                        opt.value = m.id;
                        opt.textContent = m.mondai_name + ' (' + (state ? state.currentCount + '/' : '') + m.question_count + ' câu)';
                        select.appendChild(opt);
                    });
                    wrapper.style.display = 'block';

                    if (targetMondaiId) {
                        select.value = targetMondaiId;
                    } else {
                        select.value = rule.mondais[0].id;
                    }
                    syncTargetMondaiInputs(select.value);
                } else {
                    wrapper.style.display = 'none';
                    syncTargetMondaiInputs('');
                }
            }

            syncQuestionTypeForSelectedSection(false);
            syncCategoryRequestMeta();

        }

        function clearTargetSection() {
            activeTargetSection = { code: '', name: '', bucket: '', types: '' };
            renderTargetSectionState();
            toggleImportSources(false);

            const sectionField = document.getElementById('fSectionCode');

            if (sectionField) {
                sectionField.value = '';
            }

            const wrapper = document.getElementById('targetMondaiWrapper');
            const select = document.getElementById('targetMondaiSelect');
            if (wrapper) {
                wrapper.style.display = 'none';
            }
            if (select) {
                select.innerHTML = '<option value="">-- Chọn Mondai --</option>';
            }
            syncTargetMondaiInputs('');

            renderQuestionPlacementNotice();
        }

        const importTabs = @json($importTabs);
        const groupImportStateKey = 'exam-group-import:{{ $exam->id }}';
        const hasGroupImportFeedback = @json(session()->has('group_import_message') || session()->has('group_import_error'));
        const flashedGroupImportSectionCode = @json(session('group_import_section_code'));
        const flashedGroupImportMondaiId = @json(session('group_import_mondai_id'));
        let appliedGroupSearch = '';

        function saveGroupImportState(submittedForm) {
            const counts = {};
            document.querySelectorAll('#groupList form[action$="/import-group"]').forEach((form) => {
                const groupId = form.querySelector('input[name="group_id"]')?.value;
                if (groupId) counts[groupId] = form.querySelector('input[name="requested_count"]')?.value || '';
            });

            const selectedItems = {};
            document.querySelectorAll('.group-cb:checked').forEach((input) => {
                const groupId = input.dataset.group;
                if (!selectedItems[groupId]) selectedItems[groupId] = [];
                selectedItems[groupId].push(input.dataset.qid);
            });

            const state = {
                sectionCode: activeTargetSection.code,
                mondaiId: activeTargetMondaiId,
                groupId: submittedForm.querySelector('input[name="group_id"]')?.value || '',
                openGroups: [...document.querySelectorAll('[id^="group-items-"]')]
                    .filter((box) => box.style.display !== 'none')
                    .map((box) => box.id.replace('group-items-', '')),
                selectedItems,
                counts,
                search: document.getElementById('groupSearch')?.value || '',
                appliedSearch: appliedGroupSearch,
                listScrollTop: document.getElementById('groupList')?.scrollTop || 0,
                scrollY: window.scrollY,
            };

            try {
                sessionStorage.setItem(groupImportStateKey, JSON.stringify(state));
            } catch (error) {
                return;
            }
        }

        function restoreGroupImportState() {
            let state;

            try {
                state = JSON.parse(sessionStorage.getItem(groupImportStateKey) || 'null');
                sessionStorage.removeItem(groupImportStateKey);
            } catch (error) {
                state = null;
            }

            if (!state && hasGroupImportFeedback) {
                state = {
                    sectionCode: flashedGroupImportSectionCode,
                    mondaiId: flashedGroupImportMondaiId,
                };
            }

            if (!state || !document.getElementById('imp-group')) return;

            state.sectionCode ||= flashedGroupImportSectionCode;
            state.mondaiId ||= flashedGroupImportMondaiId;

            const importContainer = document.getElementById('import_tabs_container');
            importContainer?.classList.add('is-open');
            showImportTab('group');

            const card = [...document.querySelectorAll('[data-section-card]')]
                .find((item) => item.dataset.sectionCode === state.sectionCode);
            if (card) {
                selectTargetSection(card.dataset.sectionCode, card.dataset.sectionName, card.dataset.sectionBucket, card.dataset.sectionTypes, state.mondaiId);
            }

            document.querySelectorAll('#groupList form[action$="/import-group"]').forEach((form) => {
                const groupId = form.querySelector('input[name="group_id"]')?.value;
                const input = form.querySelector('input[name="requested_count"]');
                if (groupId && input && Object.prototype.hasOwnProperty.call(state.counts || {}, groupId)) input.value = state.counts[groupId];
            });

            const groupSearch = document.getElementById('groupSearch');
            if (groupSearch) groupSearch.value = state.search || '';
            filterGroups(false, state.appliedSearch ?? state.search ?? '');

            pendingGroupSelectionRefs = state.selectedItems || {};
            (state.openGroups || []).forEach((groupId) => {
                const box = document.getElementById('group-items-' + groupId);
                if (box && box.style.display === 'none') toggleGroup(groupId);
            });

            window.requestAnimationFrame(() => {
                const groupList = document.getElementById('groupList');
                if (groupList) groupList.scrollTop = Math.max(0, Number(state.listScrollTop) || 0);
            });

            const fallbackScrollY = importContainer
                ? importContainer.getBoundingClientRect().top + window.scrollY - 100
                : 0;
            const scrollY = Math.max(0, Number(state.scrollY ?? fallbackScrollY) || 0);
            if ('scrollRestoration' in history) history.scrollRestoration = 'manual';
            window.addEventListener('load', function () {
                window.requestAnimationFrame(() => {
                    window.scrollTo(0, scrollY);
                    window.setTimeout(() => {
                        window.scrollTo(0, scrollY);
                        if ('scrollRestoration' in history) history.scrollRestoration = 'auto';
                    }, 120);
                });
            }, { once: true });
        }

        function showImportTab(tab) {
            importTabs.forEach((t) => {
                const panel = document.getElementById('imp-' + t);
                const tabButton = document.getElementById('tab-' + t);

                if (panel) {
                    panel.style.display = t === tab ? 'block' : 'none';
                }

                if (tabButton) {
                    tabButton.classList.toggle('active', t === tab);
                }
            });


        }

        function setCatMode(mode) {
            const autoForm   = document.getElementById('catAutoForm');
            const manualForm = document.getElementById('catManualForm');
            const detailPanel = document.getElementById('categoryQuestionPickerPanel');

            if (mode === 'auto') {
                autoForm.style.display   = '';
                manualForm.style.display = 'none';
                if (detailPanel) {
                    detailPanel.style.display = 'none';
                }
            } else if (mode === 'manual') {
                autoForm.style.display   = 'none';
                manualForm.style.display = '';
                if (detailPanel) {
                    detailPanel.style.display = 'none';
                }
            } else {
                autoForm.style.display = 'none';
                manualForm.style.display = 'none';

                if (detailPanel) {
                    detailPanel.style.display = '';
                }
            }

            const autoSel   = document.getElementById('catAutoSelect');
            const manualSel = document.getElementById('catManualSelect');
            const detailSel = document.getElementById('categoryQuestionPickerSelect');
            if (mode === 'auto' && manualSel && autoSel) autoSel.value = manualSel.value;
            if (mode === 'manual' && autoSel && manualSel) manualSel.value = autoSel.value;
            if (mode === 'detail') {
                loadCategoryQuestionPicker((detailSel?.value || manualSel?.value || autoSel?.value || '').toString());
            }

            document.querySelectorAll('input[name="cat_mode_sel"]').forEach(r => {
                const lbl = r.closest('label');

                if (lbl) {
                    lbl.classList.toggle('is-active', r.value === mode);
                }
            });
        }

        function splitCountsByDifficultyProfile(total, customProfile = null) {
            const normalizedTotal = Math.max(0, parseInt(total || '0', 10) || 0);

            const liveProfile = getCurrentExamDifficultyProfile();
            let pEasy = parseInt(liveProfile.de || 0, 10);
            let pMedium = parseInt(liveProfile.trung_binh || 0, 10);
            let pHard = parseInt(liveProfile.kho || 0, 10);

            if (customProfile && (customProfile.de > 0 || customProfile.trung_binh > 0 || customProfile.kho > 0)) {
                pEasy = parseInt(customProfile.de || 0, 10);
                pMedium = parseInt(customProfile.trung_binh || 0, 10);
                pHard = parseInt(customProfile.kho || 0, 10);
            }

            const profile = {
                easy: Math.max(0, pEasy),
                medium: Math.max(0, pMedium),
                hard: Math.max(0, pHard),
            };
            const profileSum = profile.easy + profile.medium + profile.hard;

            if (normalizedTotal <= 0) {
                return { easy: 0, medium: 0, hard: 0 };
            }

            if (profileSum <= 0) {
                const base = Math.floor(normalizedTotal / 3);
                const remainder = normalizedTotal - (base * 3);

                return {
                    easy: base + (remainder > 0 ? 1 : 0),
                    medium: base + (remainder > 1 ? 1 : 0),
                    hard: base,
                };
            }

            const buckets = [
                { key: 'easy', raw: normalizedTotal * profile.easy / profileSum },
                { key: 'medium', raw: normalizedTotal * profile.medium / profileSum },
                { key: 'hard', raw: normalizedTotal * profile.hard / profileSum },
            ].map((bucket) => ({
                ...bucket,
                value: Math.floor(bucket.raw),
                fraction: bucket.raw - Math.floor(bucket.raw),
            }));

            let assigned = buckets.reduce((sum, bucket) => sum + bucket.value, 0);
            let remaining = normalizedTotal - assigned;

            buckets
                .slice()
                .sort((left, right) => {
                    if (right.fraction !== left.fraction) {
                        return right.fraction - left.fraction;
                    }

                    return right.raw - left.raw;
                })
                .forEach((bucket) => {
                    if (remaining <= 0) {
                        return;
                    }

                    const target = buckets.find((item) => item.key === bucket.key);

                    if (target) {
                        target.value += 1;
                        remaining--;
                    }
                });

            return {
                easy: buckets.find((bucket) => bucket.key === 'easy')?.value || 0,
                medium: buckets.find((bucket) => bucket.key === 'medium')?.value || 0,
                hard: buckets.find((bucket) => bucket.key === 'hard')?.value || 0,
            };
        }

        function autoFillCategoryDifficultyCounts() {
            const totalInput = document.getElementById('catManualTotalInput');
            const easyInput = document.getElementById('catEasyInput');
            const mediumInput = document.getElementById('catMediumInput');
            const hardInput = document.getElementById('catHardInput');

            if (!totalInput || !easyInput || !mediumInput || !hardInput) {
                return;
            }

            const savedProfile = {
                de: categoryDifficultyProfile.easy,
                trung_binh: categoryDifficultyProfile.medium,
                kho: categoryDifficultyProfile.hard,
            };

            if (!hasDifficultyProfileValues(savedProfile)) {
                syncCategoryRequestMeta();
                return;
            }

            const distribution = splitCountsByDifficultyProfile(totalInput.value, savedProfile);
            easyInput.value = distribution.easy;
            mediumInput.value = distribution.medium;
            hardInput.value = distribution.hard;
            syncCategoryRequestMeta();
        }

        const categoryQuestionPickerCache = {};

        function renderCategoryQuestionPickerEmpty(message) {
            const list = document.getElementById('categoryQuestionPickerList');
            const meta = document.getElementById('categoryQuestionPickerMeta');

            if (list) {
                list.innerHTML = `<div class="ex-cat-picker-empty">${editEscapeHtml(message)}</div>`;
            }

            if (meta) {
                meta.textContent = message;
            }

            updateCategoryQuestionPickerCount();
        }

        function renderCategoryQuestionPickerLoading(message = 'Đang tải câu hỏi trong danh mục...') {
            const list = document.getElementById('categoryQuestionPickerList');
            const meta = document.getElementById('categoryQuestionPickerMeta');

            if (list) {
                list.innerHTML = `<div class="ex-cat-picker-empty"><i class="fa fa-spinner fa-spin"></i> ${editEscapeHtml(message)}</div>`;
            }

            if (meta) {
                meta.textContent = 'Đang tải...';
            }

            updateCategoryQuestionPickerCount();
        }

        function buildCategoryQuestionPickerBadges(question) {
            const badges = [];
            const typeLabel = editEscapeHtml(question.loai_label || question.loai || 'Câu hỏi');
            const difficultyLabel = editEscapeHtml(question.do_kho_label || question.do_kho || '');
            const difficultyCode = String(question.do_kho || '');
            const difficultyConfig = difficultyCode === 'de'
                ? ['#dcfce7', '#166534']
                : (difficultyCode === 'kho' ? ['#fee2e2', '#991b1b'] : ['#fef3c7', '#92400e']);

            badges.push(`<span class="ex-cat-picker-badge" style="background:#eef2ff;color:#4338ca">${typeLabel}</span>`);

            if (difficultyLabel) {
                badges.push(`<span class="ex-cat-picker-badge" style="background:${difficultyConfig[0]};color:${difficultyConfig[1]}"><i class="fa fa-signal"></i> ${difficultyLabel}</span>`);
            }

            if (question.ten_monhoc) {
                badges.push(`<span class="ex-cat-picker-badge" style="background:#eff6ff;color:#1d4ed8">${editEscapeHtml(question.ten_monhoc)}</span>`);
            }

            if (question.chuong) {
                badges.push(`<span class="ex-cat-picker-badge" style="background:#f8fafc;color:#475569">${editEscapeHtml(question.chuong)}</span>`);
            }

            if (question.tag) {
                badges.push(`<span class="ex-cat-picker-badge" style="background:#fdf2f8;color:#be185d"><i class="fa fa-tag"></i> ${editEscapeHtml(question.tag)}</span>`);
            }

            return badges.join('');
        }

        function renderCategoryQuestionPickerItems(items) {
            const list = document.getElementById('categoryQuestionPickerList');
            const meta = document.getElementById('categoryQuestionPickerMeta');

            if (!list) {
                return;
            }

            if (!Array.isArray(items) || items.length === 0) {
                renderCategoryQuestionPickerEmpty('Danh mục này hiện chưa có câu hỏi phù hợp để import.');
                return;
            }

            list.innerHTML = items.map((question, index) => {
                const searchText = [
                    question.preview_text,
                    question.loai_label,
                    question.do_kho_label,
                    question.tag,
                    question.ten_monhoc,
                    question.chuong,
                ].filter(Boolean).join(' ');

                return `
                    <label class="ex-cat-picker-item" data-search="${editEscapeHtml(searchText.toLowerCase())}">
                        <input type="checkbox" name="qb_ids[]" value="${question.id}" class="category-bank-cb" onchange="updateCategoryQuestionPickerCount()">
                        <div style="flex:1;min-width:0">
                            <div class="ex-cat-picker-title"><strong>Câu ${index + 1}.</strong> ${editEscapeHtml(question.preview_text || 'Câu hỏi không có nội dung xem nhanh.')}</div>
                            <div class="ex-cat-picker-meta">${buildCategoryQuestionPickerBadges(question)}</div>
                            <div class="ex-cat-picker-inline-actions">
                                <button type="button" class="ex-btn" style="min-width:unset;padding:8px 14px" onclick="event.preventDefault(); event.stopPropagation(); openCategoryQuestionPreview(${question.id})"><i class="fa fa-eye"></i> Xem chi tiết</button>
                            </div>
                        </div>
                    </label>
                `;
            }).join('');

            if (meta) {
                meta.textContent = `${items.length} câu trong danh mục`;
            }

            filterCategoryQuestionPicker();
        }

        async function loadCategoryQuestionPicker(catId, force = false) {
            const normalizedCatId = String(catId || '').trim();
            const panel = document.getElementById('categoryQuestionPickerPanel');

            if ((!panel || panel.style.display === 'none') && !force) {
                return;
            }

            if (!normalizedCatId) {
                renderCategoryQuestionPickerEmpty('Chọn danh mục để tải danh sách câu hỏi.');
                return;
            }

            if (!force && Array.isArray(categoryQuestionPickerCache[normalizedCatId])) {
                renderCategoryQuestionPickerItems(categoryQuestionPickerCache[normalizedCatId]);
                return;
            }

            renderCategoryQuestionPickerLoading();

            try {
                const response = await fetch(`/admincp/center/thi/ajax/bank-category/${normalizedCatId}/questions`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                const items = await response.json().catch(() => []);

                if (!response.ok || !Array.isArray(items)) {
                    throw new Error('Không tải được danh sách câu hỏi theo danh mục.');
                }

                categoryQuestionPickerCache[normalizedCatId] = items;
                renderCategoryQuestionPickerItems(items);
            } catch (error) {
                renderCategoryQuestionPickerEmpty(error.message || 'Không tải được danh sách câu hỏi.');
            }
        }

        function filterCategoryQuestionPicker() {
            const keyword = String(document.getElementById('categoryQuestionPickerSearch')?.value || '').trim().toLowerCase();
            const items = document.querySelectorAll('.ex-cat-picker-item');

            items.forEach((item) => {
                const haystack = String(item.getAttribute('data-search') || '').toLowerCase();
                item.style.display = !keyword || haystack.includes(keyword) ? '' : 'none';
            });

            updateCategoryQuestionPickerCount();
        }

        function selectCategoryQuestionPicker(checked) {
            document.querySelectorAll('.category-bank-cb').forEach((checkbox) => {
                const item = checkbox.closest('.ex-cat-picker-item');

                if (item && item.style.display !== 'none') {
                    checkbox.checked = checked;
                }
            });

            updateCategoryQuestionPickerCount();
        }

        function updateCategoryQuestionPickerCount() {
            const checkedBoxes = Array.from(document.querySelectorAll('.category-bank-cb:checked'));
            const counter = document.getElementById('categoryQuestionPickerCount');
            const submitButton = document.getElementById('categoryQuestionPickerSubmit');

            document.querySelectorAll('.ex-cat-picker-item').forEach((item) => {
                const checkbox = item.querySelector('.category-bank-cb');
                item.classList.toggle('is-selected', !!checkbox?.checked);
            });

            if (counter) {
                counter.textContent = `${checkedBoxes.length} câu đã chọn`;
            }

            if (submitButton) {
                submitButton.disabled = checkedBoxes.length === 0;
            }
        }

        function refreshCategoryQuestionPicker() {
            const catId = (
                document.getElementById('categoryQuestionPickerSelect')?.value
                || document.getElementById('catManualSelect')?.value
                || document.getElementById('catAutoSelect')?.value
                || ''
            ).toString();
            loadCategoryQuestionPicker(catId, true);
        }

        function openCategoryQuestionPreview(questionId) {
            previewQ({
                id: questionId,
                source: 'bank'
            });
        }

        function updateCatInventory(catId) {
            const autoSel   = document.getElementById('catAutoSelect');
            const manualSel = document.getElementById('catManualSelect');
            const detailSel = document.getElementById('categoryQuestionPickerSelect');
            const detailInput = document.getElementById('categoryQuestionPickerCategoryInput');
            if (autoSel && autoSel.value !== catId) autoSel.value = catId;
            if (manualSel && manualSel.value !== catId) manualSel.value = catId;
            if (detailSel && detailSel.value !== catId) detailSel.value = catId;
            if (detailInput) detailInput.value = catId || '';

            const bar = document.getElementById('cat_inventory_bar');

            if (!catId || !categoryInventory[catId]) {
                if (bar) bar.style.display = 'none';
                loadCategoryQuestionPicker(catId);

                return;
            }

            const inv = categoryInventory[catId];
            document.getElementById('inv_total').textContent  = inv.total  ?? 0;
            document.getElementById('inv_easy').textContent   = inv.easy   ?? 0;
            document.getElementById('inv_medium').textContent = inv.medium ?? 0;
            document.getElementById('inv_hard').textContent   = inv.hard   ?? 0;

            const autoTotalInput = document.getElementById('catAutoTotalInput');
            const totalInput = document.getElementById('catManualTotalInput');
            const easyIn   = document.getElementById('catEasyInput');
            const mediumIn = document.getElementById('catMediumInput');
            const hardIn   = document.getElementById('catHardInput');
            if (autoTotalInput) {
                autoTotalInput.max = inv.total ?? 0;
            }

            if (totalInput) {
                totalInput.max = inv.total ?? 0;
            }

            if (easyIn) {
                easyIn.placeholder = '0 / ' + (inv.easy ?? 0) + ' câu';
                easyIn.max = inv.easy ?? 0;
            }

            if (mediumIn) {
                mediumIn.placeholder = '0 / ' + (inv.medium ?? 0) + ' câu';
                mediumIn.max = inv.medium ?? 0;
            }

            if (hardIn) {
                hardIn.placeholder = '0 / ' + (inv.hard ?? 0) + ' câu';
                hardIn.max = inv.hard ?? 0;
            }

            if (bar) bar.style.display = '';
            syncCategoryRequestMeta();
            loadCategoryQuestionPicker(catId);
        }

        function syncCategoryRequestMeta() {
            const catId = (document.getElementById('catManualSelect')?.value || document.getElementById('catAutoSelect')?.value || '').toString();
            const inv = categoryInventory[catId] || { total: 0, easy: 0, medium: 0, hard: 0 };
            const sectionRequestedCount = getTargetSectionRequestedCount();
            const autoTotalInput = document.getElementById('catAutoTotalInput');
            const autoTotalMeta = document.getElementById('catAutoTotalMeta');
            const totalInput = document.getElementById('catManualTotalInput');
            const totalMeta = document.getElementById('catTotalMeta');

            if (autoTotalInput && autoTotalMeta) {
                const requestedTotal = Math.max(0, parseInt(autoTotalInput.value || '0', 10) || 0);
                const enoughTotal = requestedTotal <= (inv.total ?? 0);
                const sectionText = sectionRequestedCount > 0
                    ? `Phần thi đang chọn cần ${sectionRequestedCount} câu`
                    : `Bạn đang yêu cầu ${requestedTotal} câu`;

                autoTotalMeta.textContent = `${sectionText} · danh mục hiện có ${inv.total ?? 0} câu phù hợp`;
                autoTotalMeta.style.color = enoughTotal ? '#2563eb' : '#dc2626';
                autoTotalInput.style.borderColor = enoughTotal ? '' : '#dc2626';
                autoTotalInput.style.boxShadow = enoughTotal ? '' : '0 0 0 3px rgba(220,38,38,.12)';
                autoTotalInput.setCustomValidity(enoughTotal ? '' : `Danh mục này hiện chỉ có ${inv.total ?? 0} câu phù hợp.`);
            }

            if (totalInput && totalMeta) {
                const requestedTotal = Math.max(0, parseInt(totalInput.value || '0', 10) || 0);
                const enoughTotal = requestedTotal <= (inv.total ?? 0);

                totalMeta.textContent = `${requestedTotal}/${inv.total ?? 0} câu phù hợp đang có`;
                totalMeta.style.color = enoughTotal ? '#2563eb' : '#dc2626';
                totalInput.style.borderColor = enoughTotal ? '' : '#dc2626';
                totalInput.style.boxShadow = enoughTotal ? '' : '0 0 0 3px rgba(220,38,38,.12)';
                totalInput.setCustomValidity(enoughTotal ? '' : `Danh mục này hiện chỉ có ${inv.total ?? 0} câu phù hợp.`);
            }

            const mappings = [
                { inputId: 'catEasyInput', metaId: 'catEasyMeta', available: inv.easy ?? 0, label: 'câu dễ', normalColor: '#16a34a' },
                { inputId: 'catMediumInput', metaId: 'catMediumMeta', available: inv.medium ?? 0, label: 'câu trung bình', normalColor: '#d97706' },
                { inputId: 'catHardInput', metaId: 'catHardMeta', available: inv.hard ?? 0, label: 'câu khó', normalColor: '#e11d48' },
            ];

            mappings.forEach(({ inputId, metaId, available, label, normalColor }) => {
                const input = document.getElementById(inputId);
                const meta = document.getElementById(metaId);

                if (!input || !meta) {
                    return;
                }

                const requested = Math.max(0, parseInt(input.value || '0', 10) || 0);
                const enough = requested <= available;

                meta.textContent = `${requested}/${available} ${label} đang có`;
                meta.style.color = enough ? normalColor : '#dc2626';
                input.style.borderColor = enough ? '' : '#dc2626';
                input.style.boxShadow = enough ? '' : '0 0 0 3px rgba(220,38,38,.12)';
                input.setCustomValidity(enough ? '' : `Chỉ còn ${available} ${label} trong hệ thống.`);
            });
        }

        ['catEasyInput', 'catMediumInput', 'catHardInput'].forEach((id) => {
            const input = document.getElementById(id);

            if (input) {
                input.addEventListener('input', syncCategoryRequestMeta);
                input.addEventListener('change', syncCategoryRequestMeta);
            }
        });

        ['input', 'change'].forEach((eventName) => {
            const autoTotalInput = document.getElementById('catAutoTotalInput');
            const totalInput = document.getElementById('catManualTotalInput');

            if (autoTotalInput) {
                autoTotalInput.addEventListener(eventName, syncCategoryRequestMeta);
            }

            if (totalInput) {
                totalInput.addEventListener(eventName, autoFillCategoryDifficultyCounts);
            }
        });

        @php
            $oldCategoryMode = old('cat_mode_sel', old('mode', 'auto'));
            if (!in_array($oldCategoryMode, ['auto', 'manual', 'detail'], true)) {
                $oldCategoryMode = 'auto';
            }
        @endphp
        setCatMode(@json($oldCategoryMode));
        updateCatInventory(
            (document.getElementById('catManualSelect')?.value || document.getElementById('catAutoSelect')?.value || '').toString()
        );
        syncCategoryRequestMeta();
        renderTargetSectionState();
        renderQuestionPlacementNotice();

        @if($isRandomPerStudent)
        fetch('/admincp/center/thi/{{ $exam->id }}/check-pool')
            .then((response) => response.ok ? response.json() : null)
            .then((result) => {
                const status = document.getElementById('randomPoolStatus');
                if (!status || !result || result.ok || !Array.isArray(result.issues)) return;
                status.textContent = result.issues.map((issue) => {
                    const messages = Array.isArray(issue.messages) ? issue.messages.join(' ') : '';
                    return (issue.section_name || issue.section_code || 'Phần thi') + ': ' + messages;
                }).join('\n');
                status.style.display = 'block';
            })
            .catch(() => {});
        @endif

        function filterBank() {
            const s = document.getElementById('bankSearch').value.toLowerCase();
            $(".bank-item").each(function () {
                $(this).toggle($(this).text().toLowerCase().includes(s));
            });
        }

        function normalizeGroupSearchText(value) {
            return String(value || '').toLowerCase().normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/đ/g, 'd');
        }

        function filterGroups(resetScroll = true, keywordOverride = null) {
            const list = document.getElementById('groupList');
            if (!list) return;

            appliedGroupSearch = keywordOverride === null
                ? (document.getElementById('groupSearch')?.value || '').trim()
                : keywordOverride;
            const keyword = normalizeGroupSearchText(appliedGroupSearch);
            const cards = [...list.querySelectorAll('.group-card')];
            let visibleCount = 0;

            cards.forEach((card) => {
                const matches = normalizeGroupSearchText(card.dataset.groupSearch).includes(keyword);
                card.style.display = matches ? '' : 'none';
                if (matches) visibleCount++;
            });

            const count = document.getElementById('groupSearchCount');
            const empty = document.getElementById('groupSearchEmpty');
            if (count) count.textContent = `${visibleCount}/${cards.length} nhóm`;
            if (empty) {
                empty.style.display = visibleCount === 0 ? 'block' : 'none';
                empty.textContent = cards.length === 0
                    ? 'Chưa có nhóm câu hỏi trong ngân hàng.'
                    : 'Không tìm thấy nhóm câu hỏi phù hợp. Thử từ khóa khác nhé.';
            }
            if (resetScroll) list.scrollTop = 0;
        }
        function bankSelectAll(b) { $(".bank-cb").each(function () { if ($(this).closest('.bank-item').css('display') !== 'none') $(this).prop("checked", b); }); updateBankCount(); }
        function updateBankCount() {
            document.getElementById('bankSelectedCount').innerText = $(".bank-cb:checked").length + " câu đã chọn";
            $('.bank-item').each(function () {
                $(this).toggleClass('is-selected', !!$(this).find('.bank-cb').prop('checked'));
            });
        }

        function getRequestedImportCountFromForm(form) {
            if (!form) {
                return 0;
            }

            if (form.id === 'catManualForm') {
                return ['catEasyInput', 'catMediumInput', 'catHardInput'].reduce((sum, id) => {
                    const input = document.getElementById(id);
                    return sum + Math.max(0, parseInt(input?.value || '0', 10) || 0);
                }, 0);
            }

            if (form.id === 'bankImportForm') {
                return form.querySelectorAll('.bank-cb:checked').length;
            }

            if (form.id === 'categoryQuestionPickerForm') {
                return form.querySelectorAll('.category-bank-cb:checked').length;
            }

            if (form.id === 'groupImportForm') {
                return form.querySelectorAll('input[name="qb_ids[]"]').length;
            }

            const groupId = form.querySelector('input[name="group_id"]')?.value;

            if (groupId) {
                const requestedCount = form.querySelector('input[name="requested_count"]')?.value;
                return Math.max(0, parseInt(requestedCount || groupImportCounts?.[groupId] || 0, 10) || 0);
            }

            const countInput = form.querySelector('input[name="count"], input[name="manual_total_count"]');

            return Math.max(0, parseInt(countInput?.value || '0', 10) || 0);
        }

        function validateTargetMondaiImportRequest(form) {
            const targetMondaiValue = form?.querySelector('.js-target-mondai-input')?.value || '';

            if (!targetMondaiValue) {
                return true;
            }

            const state = getTargetMondaiState(targetMondaiValue);

            if (!state) {
                showExamNotice('Mondai đang chọn không còn hợp lệ. Vui lòng tải lại trang và chọn lại.', 'warning');
                return false;
            }

            const requestedCount = getRequestedImportCountFromForm(form);

            if (requestedCount <= state.remainingCount) {
                return true;
            }

            showExamNotice(
                'Mondai "' + state.name + '" chỉ còn ' + state.remainingCount + '/' + state.requiredCount + ' câu trống. Bạn đang yêu cầu ' + requestedCount + ' câu.',
                'warning'
            );

            return false;
        }

        function decodeExamPickerEntities(value) {
            const input = document.createElement('textarea');
            input.innerHTML = String(value || '');

            return input.value;
        }

        function escapeExamPickerHtml(value) {
            const input = document.createElement('div');
            input.textContent = String(value || '');

            return input.innerHTML;
        }

        function renderExamPickerRichText(value, emptyHtml = '') {
            const decoded = decodeExamPickerEntities(value).trim();

            if (!decoded) {
                return emptyHtml;
            }

            if (decoded !== decoded.replace(/<[^>]*>/g, '')) {
                return decoded;
            }

            return escapeExamPickerHtml(decoded).replace(/\r\n|\r|\n/g, '<br>');
        }

        const groupLoaded = {};
        let pendingGroupSelectionRefs = {};
        function toggleGroup(gId, header) {
            const box = document.getElementById('group-items-' + gId);
            const isOpen = box.style.display !== 'none';
            const chevron = document.getElementById('group-chevron-' + gId);
            box.style.display = isOpen ? 'none' : 'block';
            box.closest('.group-card')?.classList.toggle('is-expanded', !isOpen);
            if (chevron) chevron.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(180deg)';

            if (!isOpen && !groupLoaded[gId]) {
                fetch('/admincp/center/thi/ajax/group/' + gId + '/items').then(r => r.json()).then(items => {
                    groupLoaded[gId] = true;
                    let html = '<div style="margin-bottom:10px;display:flex;gap:8px;flex-wrap:wrap"><button type="button" onclick="groupSelectAll(' + gId + ',true)" class="ex-btn" style="min-width:unset;padding:8px 14px">Chọn hết nhóm</button> <button type="button" onclick="groupSelectAll(' + gId + ',false)" class="ex-btn" style="min-width:unset;padding:8px 14px">Bỏ chọn</button></div>';
                    items.forEach((q, i) => {
                        html += `<label class="bank-item" style="display:flex;align-items:flex-start;gap:10px;padding:8px 12px;border-bottom:1px solid #f1f5f9;cursor:pointer;margin:0">
                        <input type="checkbox" data-group="${gId}" data-qid="${q.question_id}" class="group-cb" onchange="updateGroupCount(${gId})" style="accent-color:#7c3aed">
                        <div style="flex:1;font-size:13px"><strong>Câu ${i + 1}.</strong> ${renderExamPickerRichText(q.noi_dung, '<span style="color:#94a3b8">Chưa có nội dung câu hỏi</span>')}</div>
                    </label>`;
                    });
                    box.innerHTML = html;
                    const selectedIds = pendingGroupSelectionRefs[gId] || [];
                    if (selectedIds.length > 0) {
                        box.querySelectorAll('.group-cb').forEach((input) => {
                            input.checked = selectedIds.includes(input.dataset.qid);
                        });
                        updateGroupCount(gId);
                    }
                });
            }
        }
        function groupSelectAll(gId, v) { $(`[data-group="${gId}"]`).prop("checked", v); updateGroupCount(gId); }
        function updateGroupCount(gId) {
            $(`#group-count-${gId}`).text($(`[data-group="${gId}"]:checked`).length + '/' + $(`[data-group="${gId}"]`).length + ' đã chọn');
            const total = $('.group-cb:checked').length;
            $('#groupTotalCount').text(total + ' câu được chọn');
            const container = $('#groupHiddenInputs').empty();
            $('.group-cb:checked').each(function () { container.append(`<input type="hidden" name="qb_ids[]" value="${$(this).data('qid')}">`); });
        }

        function loadExamList() {
            $('#examLoading').show();
            fetch('/admincp/center/thi/ajax/exams').then(r => r.json()).then(exams => {
                const sel = $('#examSelect');
                exams.forEach(e => sel.append(`<option value="${e.id}">${e.title} (${e.so_cau} câu)</option>`));
                $('#examLoading').hide();
            });
        }
        function loadExamQuestions() {
            const examId = $('#examSelect').val();
            if (!examId) return;
            $('#examLoading').show();
            fetch('/admincp/center/thi/ajax/exam/' + examId + '/questions').then(r => r.json()).then(qs => {
                $('#examLoading').hide();
                let html = '';
                qs.forEach((q, i) => {
                    html += `<label class="exam-q-item" style="display:flex;gap:10px;padding:10px;border-bottom:1px solid #f1f5f9;cursor:pointer">
                    <input type="checkbox" data-qid="${q.id}" class="exam-q-cb" onchange="updateExamCount()" style="accent-color:#7c3aed">
                    <div style="flex:1;font-size:13px"><strong>Câu ${i + 1}.</strong> ${renderExamPickerRichText(q.content, '<span style="color:#94a3b8">Chưa có nội dung câu hỏi</span>')}</div>
                </label>`;
                });
                $('#examQuestionList').html(html).show();
                $('#examImportForm').show();
            });
        }
        function examSelectAll(v) { $('.exam-q-cb').prop('checked', v); updateExamCount(); }
        function updateExamCount() {
            const total = $('.exam-q-cb:checked').length;
            $('#examSelectedCount').text(total + ' câu được chọn');
            $('.exam-q-cb').each(function () {
                $(this).closest('.exam-q-item').toggleClass('selected', this.checked);
            });
            const container = $('#examHiddenInputs').empty();
            $('.exam-q-cb:checked').each(function () { container.append(`<input type="hidden" name="exam_q_ids[]" value="${$(this).data('qid')}">`); });
        }

        function updatePointsByType() {
            const loai = document.getElementById('fLoai').value;
            const ptsInput = document.getElementById('fPoints');

            if (!ptsInput) {
                renderQuestionPlacementNotice();
                return;
            }

            if (manualTypes.includes(loai)) {
                ptsInput.value = examEssayPoint.toFixed(2);
                renderQuestionPlacementNotice();
                return;
            }

            if (typeof updateMondaiScoringUI === 'function') {
                const mondaiSelect = document.getElementById('fMondaiSelect');
                const selectedMondaiId = mondaiSelect?.value || document.getElementById('fMondaiId')?.value || '';
                const selectedMondai = Array.isArray(window.modalMondaisData)
                    ? window.modalMondaisData.find(m => String(m.id) === String(selectedMondaiId))
                    : null;

                if (selectedMondai) {
                    updateMondaiScoringUI();
                    renderQuestionPlacementNotice();
                    return;
                }
            }

            ptsInput.value = examMCPoint.toFixed(2);
            renderQuestionPlacementNotice();
        }

        function goStepBackToSettings() {
            toggleSettingsPanel(true);
        }

        function ensureExamStructureReady(actionLabel = 'hoàn thành đề thi') {
            if (editIsRandomPerStudent) {
                const liveAudit = getLiveRandomStructureAudit();

                if (liveAudit.isExactMatch) {
                    return true;
                }

                let message = 'Đề thi chưa thể ' + actionLabel + ' vì số lượng câu hỏi chưa khớp cấu hình.';

                if (liveAudit.missingTotal > 0) {
                    message += ` Còn thiếu ${liveAudit.missingTotal} câu (${liveAudit.currentTotal}/${liveAudit.configuredTotal}).`;
                } else if (liveAudit.extraTotal > 0) {
                    message += ` Đang dư ${liveAudit.extraTotal} câu (${liveAudit.currentTotal}/${liveAudit.configuredTotal}).`;
                }

                showExamNotice(message, 'error', 'settings');
                return false;
            }

            if (examStructureAudit && examStructureAudit.is_exact_match) {
                return true;
            }

            const message = examStructureAudit?.blocking_message
                || ('Đề thi chưa thể ' + actionLabel + ' vì số lượng câu hỏi chưa khớp cấu hình.');

            showExamNotice(message, 'error', 'settings');
            return false;
        }

        function toggleSessionCreateForm() {
            if (!ensureExamStructureReady('tạo suất thi')) {
                return;
            }

            $('#add_session_form').toggle();
        }

        function saveDraftAndExit() {
            if (document.getElementById('m-addModal')?.classList.contains('show') || window.__isEditingQuestion) {
                showExamNotice('Hãy lưu câu hỏi đang nhập trước khi rời trang.', 'warning', 'question');
                return;
            }

            if (document.querySelector('.bank-cb:checked, .group-cb:checked, .category-bank-cb:checked, .exam-q-cb:checked')) {
                showExamNotice('Bạn đã chọn câu hỏi nhưng chưa thêm vào đề. Hãy bấm nút thêm câu hỏi trước khi lưu nháp.', 'warning', 'import');
                return;
            }

            if (randomSourceConfigDirty) {
                showExamNotice('Hãy bấm "Lưu cấu hình nguồn" trước khi rời trang.', 'warning', 'settings');
                return;
            }

            if (window.__examWizardDirty) {
                showExamNotice('Bạn có thay đổi chưa lưu. Hãy lưu các thay đổi trước khi rời trang.', 'warning');
                return;
            }

            window.__examWizardBeforeUnload = false;
            window.location.href = '/admincp/center/thi';
        }

        async function finishQuestionStep() {
            if (!ensureExamStructureReady('hoàn thành bước này')) {
                return;
            }

            const totalQuestions = editIsRandomPerStudent
                ? getLiveRandomStructureAudit().currentTotal
                : {{ $currentQuestionCount }};

            if (totalQuestions === 0) {
                const confirmed = await window.centerConfirmModal('examActionConfirm', {
                    message: 'Đề thi hiện chưa có câu hỏi. Bạn vẫn muốn hoàn thành bước này và quay về danh sách đề thi?'
                });
                if (!confirmed) return;
            }

            @if(is_array($pendingExamTime ?? null))
            const completeForm = document.createElement('form');
            completeForm.method = 'POST';
            completeForm.action = '/admincp/center/thi/{{ $exam->id }}/finish-time';
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = @json(csrf_token());
            completeForm.appendChild(csrfInput);
            document.body.appendChild(completeForm);
            window.__examWizardDirty = false;
            completeForm.submit();
            return;
            @endif

            @if(request('embed') === 'program' && request('program_exam_new') === '1')
            window.__examWizardDirty = false;
            window.location.href = '/admincp/center/thi/{{ $exam->id }}/finish?embed=program&program_exam_new=1';
            return;
            @elseif(request('embed') === 'program')
            if (window.parent && window.parent !== window) {
                window.parent.postMessage({
                    type: 'program-exam-finished',
                    id: '{{ $exam->id }}',
                    title: '{!! addslashes($exam->title) !!}',
                    si: '{{ request('si') }}',
                    li: '{{ request('li') }}',
                    ii: '{{ request('ii') }}'
                }, window.location.origin);
                return;
            }
            @endif

            window.__examWizardDirty = false;
            window.location.href = '/admincp/center/thi/{{ $exam->id }}/finish';
        }

        async function deleteQuestion(questionId) {
            const confirmed = await window.centerConfirmModal('examActionConfirm', {
                message: 'Bạn có chắc chắn muốn xoá câu hỏi này khỏi đề thi?'
            });
            if (!confirmed) return;
            $.post('/admincp/center/thi/cau-hoi/' + questionId + '/xoa', { _token: '{{ csrf_token() }}' }, function () {
                window.location.reload();
            });
        }

        function togglePassVisibility() {
            const input = document.getElementById('exam_password_input');
            const icon = document.getElementById('toggle_pass');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }

        }
        const originUpdateAnswerFields = window.updateAnswerFields;
        window.updateAnswerFields = function () { if (originUpdateAnswerFields) originUpdateAnswerFields(); updatePointsByType(); };

        function openAddModal() {
            if (!ensureTargetSectionReady('thêm câu hỏi mới')) {
                return;
            }

            resetModalData();
            document.getElementById('modalTitle').innerHTML = '<i class="fa fa-plus"></i> Thêm câu hỏi';
            document.getElementById('questionForm').action = '/admincp/center/thi/{{ $exam->id }}/them-cau-hoi';
            const sectionField = document.getElementById('fSectionCode');
            if (sectionField && activeTargetSection.code) {
                sectionField.value = activeTargetSection.code;
            }
            const fMondaiId = document.getElementById('fMondaiId');
            if (fMondaiId) {
                fMondaiId.value = activeTargetMondaiId || '';
            }
            if (typeof updateMondaiDropdown === 'function') {
                updateMondaiDropdown();
            }
            updatePointsByType();
            syncQuestionTypeForSelectedSection(true);
            openModal('m-addModal');
        }

        function parseQuestionPayloadFromButton(button) {
            try {
                const encoded = button?.dataset?.questionB64 || '';

                if (!encoded) {
                    return null;
                }

                const json = decodeURIComponent(Array.from(atob(encoded), (char) => {
                    return '%' + char.charCodeAt(0).toString(16).padStart(2, '0');
                }).join(''));

                return JSON.parse(json);
            } catch (error) {
                console.error('Cannot parse question payload', error);
                showExamNotice('Không đọc được dữ liệu câu hỏi để mở thao tác này.', 'error', 'question');
                return null;
            }
        }

        function previewQuestionFromButton(button) {
            const payload = parseQuestionPayloadFromButton(button);
            if (!payload || !payload.id) return;
            payload.content = payload.preview_content ?? payload.content;
            if (Array.isArray(payload.children)) {
                payload.children = payload.children.map(child => ({ ...child, content: child.preview_content ?? child.content }));
            }
            previewQ(payload);
        }

        function parseChoiceOptionsForEditor(question) {
            const questionType = String(question.loai || question.type || '').toUpperCase();
            const preferJsonOptions = questionType === 'AUDIO_CHON_TRANH' || questionType === 'CHON_HINH_ANH';

            if (!preferJsonOptions && Array.isArray(question.answers) && question.answers.length) {
                return question.answers.map((answer, index) => ({
                    text: answer.content || answer.text || '',
                    image: answer.image || '',
                    is_correct: !!answer.is_correct,
                    label: answer.label || LETTERS[index] || String(index + 1),
                }));
            }

            if (Array.isArray(question.options) && question.options.length) {
                return question.options.map((option, index) => ({
                    text: option.text || option.content || '',
                    image: option.image || '',
                    is_correct: !!option.is_correct,
                    label: option.label || LETTERS[index] || String(index + 1),
                }));
            }

            try {
                const rawOptions = typeof question.options_json === 'string'
                    ? JSON.parse(question.options_json || '[]')
                    : (question.options_json || []);

                if (Array.isArray(rawOptions)) {
                    return rawOptions.map((option, index) => ({
                        text: option.text || option.content || '',
                        image: option.image || '',
                        is_correct: !!option.is_correct,
                        label: option.label || LETTERS[index] || String(index + 1),
                    }));
                }

                if (rawOptions && Array.isArray(rawOptions.options)) {
                    return rawOptions.options.map((option, index) => ({
                        text: option.text || option.content || '',
                        is_correct: !!option.is_correct,
                        image: option.image || '',
                        label: option.label || LETTERS[index] || String(index + 1),
                    }));
                }
            } catch (error) {
            }

            if (Array.isArray(question.answers) && question.answers.length) {
                return question.answers.map((answer, index) => ({
                    text: answer.content || answer.text || '',
                    image: answer.image || '',
                    is_correct: !!answer.is_correct,
                    label: answer.label || LETTERS[index] || String(index + 1),
                }));
            }

            return [];
        }

        function normalizeEditorChildType(question) {
            const rawType = String(question.loai || question.type || 'CHON_MOT').toUpperCase();

            if (['MULTIPLE', 'CHON_NHIEU'].includes(rawType)) {
                return 'CHON_NHIEU';
            }

            if (['DUNG_SAI', 'TRUE_FALSE'].includes(rawType)) {
                return 'DUNG_SAI';
            }

            return ['SINGLE', 'CHON_MOT', 'MULTIPLE_CHOICE'].includes(rawType) ? 'CHON_MOT' : rawType;
        }

        function extractNestedChildPointsLocked(question, fallbackMondaiId = null) {
            try {
                const rawOptions = typeof question.options_json === 'string'
                    ? (JSON.parse(question.options_json || '{}') || {})
                    : (question.options_json || {});

                if (rawOptions && typeof rawOptions === 'object' && !Array.isArray(rawOptions) && 'points_locked' in rawOptions) {
                    return !!rawOptions.points_locked;
                }
            } catch (error) {
            }

            const mondaiId = question.mondai_id || fallbackMondaiId || '';
            const mondai = Array.isArray(window.modalMondaisData)
                ? window.modalMondaisData.find((item) => String(item.id) === String(mondaiId))
                : null;
            const basePoints = Number(mondai?.points_per_question || 0) || 0;
            const childPoints = Number(question.points || 0) || 0;

            return basePoints > 0 && Math.abs(childPoints - basePoints) > 0.0001;
        }

        function mapNestedChildForEditor(question, index, prefix, fallbackMondaiId = null) {
            return {
                id: question.id || (prefix + '-' + index),
                noi_dung: question.content || question.noi_dung || '',
                loai: normalizeEditorChildType(question),
                points: Number(question.points || 0) || 0,
                points_locked: extractNestedChildPointsLocked(question, fallbackMondaiId),
                options: parseChoiceOptionsForEditor(question).map((option) => ({
                    text: option.text || '',
                    is_correct: !!option.is_correct,
                })),
                giai_thich: question.explanation || question.giai_thich || '',
            };
        }

        function editQuestionFromButton(button) {
            const payload = parseQuestionPayloadFromButton(button);
            if (!payload) return;
            editQ(payload);
        }

        function editQ(q) {
            resetModalData();
            window._currentQ = q;
            document.getElementById('modalTitle').innerHTML = '<i class="fa fa-pencil"></i> Chỉnh sửa câu hỏi';
            document.getElementById('questionForm').action = '/admincp/center/thi/cau-hoi/' + q.id + '/sua';
            setQuestionContentValue(q.content || '');
            setQuestionFieldValue('fGiaiThich', q.explanation || '');
            setQuestionFieldValue('fDapAnDung', q.dap_an_dung || '');
            const parentField = document.getElementById('fParentId');
            if (parentField) parentField.value = q.parent_id || '';
            const sectionField = document.getElementById('fSectionCode');
            if (sectionField) sectionField.value = q.section_code || '';
            const fMondaiId = document.getElementById('fMondaiId');
            if (fMondaiId) fMondaiId.value = q.mondai_id || '';
            if (typeof updateMondaiDropdown === 'function') {
                updateMondaiDropdown();
            }
            document.getElementById('fPoints').value = q.points || 1.0;
            const typeMap = { 'single': 'CHON_MOT', 'multiple': 'CHON_NHIEU', 'matching': 'NOI', 'short_answer': 'TL_NGAN', 'long_answer': 'TL_DAI', 'MULTIPLE_CHOICE': 'CHON_MOT', 'multiple_choice': 'CHON_MOT' };
            let finalType = typeMap[q.type] || q.type;
            const loaiEl = document.getElementById('fLoai');
            if (loaiEl) {
                let optionExists = Array.from(loaiEl.options).some(opt => opt.value === finalType);
                if (!optionExists) {
                    if (String(finalType).toUpperCase().includes('MULTIPLE') || String(finalType).toUpperCase().includes('CHOICE')) {
                        finalType = 'CHON_MOT';
                    } else if (String(finalType).toUpperCase() === 'TRUE_FALSE') {
                        finalType = 'DUNG_SAI';
                    } else {
                        finalType = 'CHON_MOT';
                    }
                }
                loaiEl.value = finalType;
            }

            _options = [];
            _pairs = [];
            _audioChildren = [];
            _passageChildren = [];

            let complexOptions = {};
            try {
                complexOptions = typeof q.options_json === 'string'
                    ? (JSON.parse(q.options_json || '{}') || {})
                    : (q.options_json || {});
            } catch (error) {
                complexOptions = {};
            }
            if (finalType === 'CHON_MOT' || finalType === 'CHON_NHIEU' || finalType === 'DUNG_SAI' || finalType === 'AUDIO_CHON_TRANH' || finalType === 'CHON_HINH_ANH') {
                _options = parseChoiceOptionsForEditor(q).map((option) => ({
                    text: option.text || '',
                    is_correct: !!option.is_correct,
                    image: option.image || '',
                }));
            } else if (q.type === 'matching') {
                _pairs = (q.answers || []).map(a => ({ id: 'p' + a.id, left: a.content, right: a.match_content }));
            }

            if (q.type === 'KEO_THA' || q.type === 'KEO_THA_CHU') {
                const distractorField = document.getElementById('fDistractors');
                if (distractorField) distractorField.value = complexOptions.extra_distractors || '';
            }

            if (q.type === 'TAI_FILE' || q.type === 'GHI_AM') {
                const allowedExtField = document.getElementById('fAllowedExt');
                const maxDurationField = document.getElementById('fMaxDuration');
                if (allowedExtField) allowedExtField.value = complexOptions.allowed_extensions || '.doc, .docx, .pdf';
                if (maxDurationField) maxDurationField.value = complexOptions.max_duration || 300;

                if (q.type === 'GHI_AM') {
                    const sampleSource = complexOptions.sample_audio_source || (complexOptions.sample_baigiang_id ? 'library' : (complexOptions.sample_audio ? 'online' : 'upload'));
                    const sampleSourceInput = document.querySelector(`input[name="sample_audio_source"][value="${sampleSource}"]`)
                        || document.querySelector('input[name="sample_audio_source"][value="upload"]');

                    if (sampleSourceInput) {
                        sampleSourceInput.checked = true;
                    }

                    if (typeof toggleSampleAudioSource === 'function') {
                        toggleSampleAudioSource();
                    }

                    const sampleAudioUrlField = document.getElementById('fSampleAudioUrl');
                    const sampleLectureField = document.getElementById('fSampleAudioBaigiang');

                    if (sampleAudioUrlField) sampleAudioUrlField.value = complexOptions.sample_audio || '';
                    if (sampleLectureField) sampleLectureField.value = complexOptions.sample_baigiang_id || '';

                    if (typeof updateSampleAudioPreview === 'function') {
                        updateSampleAudioPreview(complexOptions.sample_audio || '');
                    }
                }
            }

            if (q.type === 'AUDIO_TRAC_NGHIEM' || q.type === 'AUDIO_CHON_TRANH' || q.type === 'CHON_HINH_ANH') {
                const source = complexOptions.audio_source || (complexOptions.baigiang_id ? 'library' : (complexOptions.audio ? 'online' : 'upload'));
                const sourceInput = document.querySelector(`input[name="audio_source"][value="${source}"]`)
                    || document.querySelector('input[name="audio_source"][value="upload"]');

                if (sourceInput) {
                    sourceInput.checked = true;
                }

                if (typeof toggleAudioSource === 'function' && q.type !== 'CHON_HINH_ANH') {
                    toggleAudioSource();
                }

                const audioUrlField = document.getElementById('fAudioUrl');
                const lectureField = document.getElementById('fAudioBaigiang');
                const imageExistingField = document.getElementById('fAudioImageExisting');

                if (q.type !== 'CHON_HINH_ANH') {
                    if (audioUrlField) audioUrlField.value = complexOptions.audio || '';
                    if (lectureField) lectureField.value = complexOptions.baigiang_id || '';
                    if (imageExistingField) imageExistingField.value = complexOptions.image || '';

                    if (typeof updateAudioPreview === 'function') {
                        updateAudioPreview(complexOptions.audio || '');
                    }

                    if (typeof updateAudioImagePreview === 'function') {
                        updateAudioImagePreview(complexOptions.image || '');
                    }
                }

                if (q.type === 'AUDIO_TRAC_NGHIEM') {
                    _audioChildren = (q.children || []).map((child, idx) => mapNestedChildForEditor(child, idx, 'audio-child', q.mondai_id || child.mondai_id || null));
                }
            } else if (q.type === 'DOC_DOAN_TRAC_NGHIEM') {
                _passageChildren = (q.children || []).map((child, idx) => mapNestedChildForEditor(child, idx, 'passage-child', q.mondai_id || child.mondai_id || null));
            }

            updateAnswerFields();
            const pointsField = document.getElementById('fPoints');
            if (pointsField && Number(q.points) > 0) {
                pointsField.value = q.points;
            }
            renderQuestionPlacementNotice();
            openModal('m-addModal');
        }

        function initializeAddedQuestionList() {
            const list = document.getElementById('addedQuestionList');
            if (!list) return;

            list.querySelectorAll('.ctr-q').forEach((card) => {
                const head = card.querySelector(':scope > .ex-question-head, :scope > .ex-group-head');
                const actions = head?.querySelector('.ex-question-actions');
                if (!head || !actions) return;

                card.classList.add('is-collapsed');

                const toggle = document.createElement('button');
                toggle.type = 'button';
                toggle.className = 'ex-icon-btn ex-added-toggle';
                toggle.innerHTML = '<i class="fa fa-chevron-down" aria-hidden="true"></i>';

                const setExpanded = (expanded) => {
                    card.classList.toggle('is-collapsed', !expanded);
                    toggle.setAttribute('aria-expanded', String(expanded));
                    toggle.setAttribute('aria-label', expanded ? 'Thu gọn câu hỏi' : 'Mở chi tiết câu hỏi');
                    toggle.title = expanded ? 'Thu gọn' : 'Xem chi tiết';
                };

                setExpanded(false);
                actions.prepend(toggle);

                toggle.addEventListener('click', function (event) {
                    event.stopPropagation();
                    setExpanded(card.classList.contains('is-collapsed'));
                });

                head.addEventListener('click', function (event) {
                    if (event.target.closest('button, a, input, select, textarea, audio, video')) return;
                    if (window.getSelection()?.toString()) return;
                    setExpanded(card.classList.contains('is-collapsed'));
                });
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            initializeAddedQuestionList();
            initEditExamStructure();
            const editSettingsElements = getEditSettingsElements();
            if (editSettingsElements?.examKind) {
                editSettingsElements.examKind.addEventListener('change', syncEditAudienceModeByExamKind);
            }
            syncEditAudienceModeByExamKind();
            @if (request('open_settings'))
                toggleSettingsPanel(true);
            @endif

            document.querySelectorAll('.js-requires-target-section').forEach((form) => {
                form.addEventListener('submit', function (event) {
                    const label = form.dataset.requireTargetSectionLabel || 'import câu hỏi';
                    const explicitSectionCode = form.querySelector('.js-target-section-input')?.value || '';

                    if (!ensureTargetSectionReady(label, explicitSectionCode)) {
                        event.preventDefault();
                        return;
                    }

                    if (!validateTargetMondaiImportRequest(form)) {
                        event.preventDefault();
                    }
                });
            });

            document.querySelectorAll('#groupList form[action$="/import-group"]').forEach((form) => {
                form.addEventListener('submit', function (event) {
                    if (!event.defaultPrevented) saveGroupImportState(form);
                });
            });
            const groupSearchInput = document.getElementById('groupSearch');
            ['input', 'search'].forEach((eventName) => {
                groupSearchInput?.addEventListener(eventName, function () {
                    if (!this.value.trim()) filterGroups();
                });
            });
            filterGroups(false, '');
            restoreGroupImportState();
            const groupImportFeedback = @json(session('group_import_message') ?: session('group_import_error'));
            if (groupImportFeedback) {
                showExamNotice(groupImportFeedback, @json(session('group_import_error') ? 'error' : 'success'));
            }

            const questionForm = document.getElementById('questionForm');

            if (questionForm) {
                questionForm.addEventListener('submit', function (event) {
                    const explicitSectionCode = document.getElementById('fSectionCode')?.value || '';
                    const isEditing = isEditingQuestionForm();

                    if (!isEditing && !ensureTargetSectionReady('lưu câu hỏi', explicitSectionCode)) {
                        event.preventDefault();
                        renderQuestionPlacementNotice();
                        return;
                    }

                    if (isEditing && !String(explicitSectionCode).trim()) {
                        setQuestionPlacementAlert(
                            'Hệ thống sẽ tự gắn phần thi phù hợp cho câu hỏi này khi lưu vì dữ liệu cũ chưa đồng bộ hoàn toàn.',
                            'info'
                        );
                        return;
                    }

                    const placementValidation = validateQuestionPlacementClient(
                        document.getElementById('fLoai')?.value || '',
                        explicitSectionCode,
                        true
                    );

                    if (!placementValidation.ok) {
                        event.preventDefault();
                        setQuestionPlacementAlert(placementValidation.message, placementValidation.tone || 'error');
                        showExamNotice(placementValidation.message, placementValidation.tone || 'error', 'question');
                    }
                });
            }

            const examSessionForm = document.getElementById('examSessionForm');

            if (examSessionForm) {
                examSessionForm.addEventListener('submit', function (event) {
                    if (!ensureExamStructureReady('tạo suất thi')) {
                        event.preventDefault();
                    }
                });
            }

            const questionTypeField = document.getElementById('fLoai');
            const questionSectionField = document.getElementById('fSectionCode');

            if (questionTypeField) {
                questionTypeField.addEventListener('change', function () {
                    renderQuestionPlacementNotice();
                });
            }

            if (questionSectionField) {
                questionSectionField.addEventListener('change', function () {
                    syncQuestionTypeForSelectedSection(false);
                });
            }

            const totalIn = document.getElementById('edit_total_score');
            const mcIn = document.querySelector("[name='multiple_choice_score']");
            const esIn = document.getElementById('edit_essay_score');
            const warning = document.getElementById('edit_score_warning');
            const info = document.getElementById('edit_score_info');

            function validate() {
                const t = parseFloat(totalIn.value) || 0;
                const m = parseFloat(mcIn.value) || 0;
                const e = parseFloat(esIn.value) || 0;
                const sum = m + e;
                info.innerHTML = `<i class="fa fa-info-circle"></i> Quỹ điểm: TN (${m}đ) + TL (${e}đ) = ${sum}đ / Bài: ${t}đ`;
                if (Math.abs(sum - t) > 0.01) { warning.style.display = 'block'; info.style.color = '#be123c'; } else { warning.style.display = 'none'; info.style.color = '#64748b'; }
            }
            [totalIn, mcIn, esIn].forEach(el => { if (el) el.addEventListener('input', validate); });

            const editPassSlider = document.getElementById('edit_pass_score_slider');
            const editPassDisplay = document.getElementById('edit_pass_score_display');
            const editPassScoreHidden = document.getElementById('edit_pass_score');
            const editPassPointsInput = document.getElementById('edit_pass_points');
            const editTotalScoreInput = document.getElementById('edit_total_score');

            function syncEditSliderToPoints(pct) {
                if (editPassDisplay) editPassDisplay.textContent = pct + '%';

                if (editPassScoreHidden) editPassScoreHidden.value = pct;
                const total = parseFloat(editTotalScoreInput ? editTotalScoreInput.value : 0) || 0;

                if (total > 0 && editPassPointsInput) {
                    editPassPointsInput.value = Math.round(((total * pct) / 100) * 100) / 100;
                }
            }

            function syncEditPointsToSlider() {
                if (!editPassPointsInput || !editTotalScoreInput || !editPassSlider) return;

                const total = parseFloat(editTotalScoreInput.value) || 0;
                const pts = parseFloat(editPassPointsInput.value) || 0;

                if (total > 0) {
                    const pct = Math.min(100, Math.max(0, Math.round((pts / total) * 100)));
                    editPassSlider.value = pct;
                    if (editPassDisplay) editPassDisplay.textContent = pct + '%';

                    if (editPassScoreHidden) editPassScoreHidden.value = pct;
                }
            }

            if (editPassSlider) {
                editPassSlider.addEventListener('input', function () {
                    syncEditSliderToPoints(parseInt(this.value, 10));
                });
            }

            if (editPassPointsInput) {
                editPassPointsInput.addEventListener('input', syncEditPointsToSlider);
                editPassPointsInput.addEventListener('change', syncEditPointsToSlider);
            }

            updateBankCount();
        });

        let sessionStudents = [];
        let classStudents = [];

        function manageStudents(sessionId, sessionName) {
            $('#manage_session_id').val(sessionId);
            $('#ssModalTitle').text('Suất: ' + sessionName);
            $('#class_student_list').html('<p style="text-align:center;padding:20px;color:#94a3b8"><i class="fa fa-spinner fa-spin"></i> Đang tải...</p>');

            Promise.all([
                fetch(`/admincp/center/thi/{{ $exam->id }}/class-students`).then(r => r.json()),
                fetch(`/admincp/center/thi/session/${sessionId}/students`).then(r => r.json())
            ]).then(([classData, sessionData]) => {
                classStudents = classData;
                sessionStudents = sessionData.map(s => s.masv);
                renderClassStudents();
                $('#m-manageStudents').modal('show');
            });
        }

        function renderClassStudents() {
            let html = '';
            classStudents.forEach(s => {
                const checked = sessionStudents.includes(s.masv) ? 'checked' : '';
                html += `
            <label class="bank-item" style="display:flex;align-items:center;gap:10px;padding:8px 12px;border-bottom:1px solid #f1f5f9;cursor:pointer;margin:0">
                <input type="checkbox" class="ss-cb" value="${s.masv}" ${checked} onchange="updateSSCount()" style="accent-color:#7c3aed">
                <div style="flex:1;font-size:13px"><strong>${s.masv}</strong> — ${s.hodem} ${s.ten}</div>
            </label>`;
            });
            $('#class_student_list').html(html || '<p style="text-align:center;padding:20px;color:#94a3b8">Không có SV nào trong lớp này.</p>');
            updateSSCount();
        }

        function selAllClass(v) { $('.ss-cb').prop('checked', v); updateSSCount(); }

        function updateSSCount() {
            const count = $('.ss-cb:checked').length;
            $('#ssSelectedCount').text(count + ' đã chọn');
        }

        function importFromTextarea() {
            const text = $('#import_masvs').val();
            const masvs = text.split('\n').map(s => s.trim()).filter(s => s.length > 0);
            if (masvs.length === 0) {
                showExamNotice('Chưa nhập mã sinh viên.', 'warning');
                return;
            }

            const masvsInClass = classStudents.map(s => s.masv);
            masvs.forEach(m => {
                if (!masvsInClass.includes(m)) {
                    classStudents.unshift({ masv: m, hodem: '(Bổ sung)', ten: '' });
                }
                if (!sessionStudents.includes(m)) sessionStudents.push(m);
            });

            $('#import_masvs').val('');
            $('.nav-pills a[href="#ss-class"]').tab('show');
            renderClassStudents();
        }

        function saveSessionStudents() {
            const sessionId = $('#manage_session_id').val();
            const masvs = $('.ss-cb:checked').map(function () { return $(this).val(); }).get();

            btn = event.target;
            btn.disabled = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang lưu...';

            $.post(`/admincp/center/thi/session/${sessionId}/sync-students`, {
                _token: '{{ csrf_token() }}',
                masvs: masvs
            }, function (res) {
                if (res.success) {
                    location.reload();
                } else {
                    showExamNotice('Có lỗi xảy ra khi cập nhật danh sách.', 'error');
                    btn.disabled = false;
                    btn.innerHTML = 'Cập nhật danh sách';
                }
            });
        }

        window.__examWizardBeforeUnload = true;

        document.addEventListener('input', function (e) {
            const t = e.target;

            if (!t) return;
            if (t.matches('.ex-section-choice, #targetMondaiSelect')) return;
            if (t.matches('input[name="cat_mode_sel"]')) return;
            if (t.closest('#import_tabs_container') && !t.closest('#randomSectionStructureBoard')) return;

            if (t.closest('.exam-show-shell') || t.closest('#m-addModal') || t.closest('#editSectionModal') || t.closest('#quickCategoryModal')) {
                window.__examWizardDirty = true;
                if (!t.closest('#m-addModal') && !t.closest('#settings_form')) {
                    randomSourceConfigDirty = true;
                    document.getElementById('randomSourceUnsavedBar')?.classList.add('is-visible');
                }
            }
        }, true);

        document.addEventListener('change', function (e) {
            const t = e.target;

            if (!t) return;
            if (t.matches('.ex-section-choice, #targetMondaiSelect')) return;
            if (t.matches('input[name="cat_mode_sel"]')) return;
            if (t.closest('#import_tabs_container') && !t.closest('#randomSectionStructureBoard')) return;

            if (t.closest('.exam-show-shell') || t.closest('#m-addModal') || t.closest('#editSectionModal') || t.closest('#quickCategoryModal')) {
                window.__examWizardDirty = true;
                if (!t.closest('#m-addModal') && !t.closest('#settings_form')) {
                    randomSourceConfigDirty = true;
                    document.getElementById('randomSourceUnsavedBar')?.classList.add('is-visible');
                }
            }
        }, true);

        document.addEventListener('submit', function (e) {
            const form = e.target;

            if (!form || form.tagName !== 'FORM') return;

            window.__isEditingQuestion = false;
            window.__examWizardDirty = false;

            if (typeof clearRandomSourceDirty === 'function') clearRandomSourceDirty();
        }, true);

        let replayingConfirmedExamClick = false;

        document.addEventListener('click', function (e) {
            if (replayingConfirmedExamClick) return;
            const target = e.target.closest('a, button, [onclick], .ex-wizard-item, .ex-back-link, .qb-btn');

            if (!target) return;
            if (target.closest('[data-section-card]')) return;
            if (target.closest('#settings_form') || target.closest('.center-confirm-modal-overlay')) return;

            if (target.closest('#m-addModal, #qbExitConfirmModal')) {
                return;
            }

            if (target.type === 'submit' || target.form) {
                return;
            }

            const onclickAttr = target.getAttribute ? (target.getAttribute('onclick') || '') : '';

            if (onclickAttr.includes('submitRandomSectionStructureBoard') ||
                onclickAttr.includes('submitEditSectionModalForm') ||
                onclickAttr.includes('saveSectionConfig') ||
                onclickAttr.includes('toggleSettingsPanel') ||
                onclickAttr.includes('closeSettingsPanel') ||
                onclickAttr.includes('saveDraftAndExit') ||
                onclickAttr.includes('openSectionConfigEditor') ||
                onclickAttr.includes('addEditSelectionSource') ||
                onclickAttr.includes('removeEditSelectionSource') ||
                onclickAttr.includes('openAddModal') ||
                onclickAttr.includes('editQ') ||
                onclickAttr.includes('editQuestionFromButton') ||
                onclickAttr.includes('previewQuestionFromButton') ||
                onclickAttr.includes('previewQ') ||
                onclickAttr.includes('openModal') ||
                onclickAttr.includes('closeModal') ||
                target.classList.contains('qb-modal-close') ||
                target.classList.contains('qb-btn-add') ||
                Boolean(target.dataset && target.dataset.questionB64)
            ) {
                return;
            }

            const href = target.getAttribute ? (target.getAttribute('href') || target.getAttribute('data-href')) : null;
            if (href === '#' || (href && href.startsWith('javascript:'))) return;

            if (target.getAttribute && target.getAttribute('target') === '_blank') return;

            if (window.__isEditingQuestion || window.__examWizardDirty || (typeof randomSourceConfigDirty !== 'undefined' && randomSourceConfigDirty)) {
                e.preventDefault();
                e.stopPropagation();
                if (e.stopImmediatePropagation) e.stopImmediatePropagation();

                window.centerConfirmModal('examUnsavedConfirm', {
                    message: 'Bạn có thay đổi chưa lưu. Nếu tiếp tục thao tác này, các thay đổi sẽ bị mất.'
                }).then(function (discard) {
                    if (!discard) return;

                    window.__isEditingQuestion = false;
                    window.__examWizardDirty = false;
                    if (typeof clearRandomSourceDirty === 'function') clearRandomSourceDirty();

                    replayingConfirmedExamClick = true;
                    try {
                        target.click();
                    } finally {
                        replayingConfirmedExamClick = false;
                    }
                });
            }
        }, true);

        window.addEventListener('beforeunload', function (e) {
            if (window.__examWizardBeforeUnload && (window.__examWizardDirty || (typeof randomSourceConfigDirty !== 'undefined' && randomSourceConfigDirty))) {
                e.preventDefault();
                e.returnValue = 'Bạn đang có thay đổi chưa lưu.';

                return e.returnValue;
            }
        });
    </script>
