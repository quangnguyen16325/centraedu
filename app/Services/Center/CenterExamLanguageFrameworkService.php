<?php

namespace App\Services\Center;

use App\Constants\KiemTraCuoiHocPhanConstants;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CenterExamLanguageFrameworkService
{
    /**
     * Validate language framework sections against the selected template rules.
     *
     * @param array $sections
     * @param string $languageCode
     * @param string $frameworkCode
     * @param string|null $levelCode
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function validateLanguageFrameworkSections(
        array $sections,
        string $languageCode,
        string $frameworkCode,
        ?string $levelCode = null
    ): void {
        $frameworkRule = $this->getLanguageFrameworkSectionRule($languageCode, $frameworkCode, $levelCode);

        if (!$frameworkRule) {
            throw ValidationException::withMessages([
                'framework_code' => 'Khung đề ngôn ngữ không hợp lệ hoặc chưa có cấu hình section mẫu.',
            ]);
        }

        $configuredSections = collect($sections)
            ->filter(static fn ($section): bool => is_array($section) && !empty($section['section_code']))
            ->keyBy(static fn ($section): string => (string)$section['section_code']);
        $expectedSections = $frameworkRule['sections'] ?? [];
        $expectedSectionCodes = array_keys($expectedSections);
        $missingSectionCodes = array_values(array_filter(
            $expectedSectionCodes,
            static fn ($sectionCode): bool => !$configuredSections->has($sectionCode)
        ));

        if (!empty($missingSectionCodes)) {
            throw ValidationException::withMessages([
                'sections_json' => 'Khung đề đang thiếu các section bắt buộc: ' . implode(', ', $missingSectionCodes) . '.',
            ]);
        }

        if (!($frameworkRule['allow_extra_sections'] ?? false)) {
            $unexpectedSectionCodes = $configuredSections->keys()
                ->filter(static fn ($sectionCode): bool => !in_array($sectionCode, $expectedSectionCodes, true))
                ->values()
                ->all();

            if (!empty($unexpectedSectionCodes)) {
                throw ValidationException::withMessages([
                    'sections_json' => 'Khung đề hiện có section không thuộc mẫu đã chọn: ' . implode(', ', $unexpectedSectionCodes) . '.',
                ]);
            }
        }

        foreach ($expectedSections as $sectionCode => $sectionRule) {
            $section = $configuredSections->get($sectionCode);

            if (!$section) {
                continue;
            }

            $expectedBucket = (string)($sectionRule['bucket'] ?? 'objective');
            $actualBucket = (string)($section['question_bucket'] ?? 'objective');

            if ($actualBucket !== $expectedBucket) {
                throw ValidationException::withMessages([
                    'sections_json' => "Section {$sectionCode} phải thuộc nhóm {$expectedBucket}.",
                ]);
            }

            $requiredTypes = collect($sectionRule['requires_any_types'] ?? [])
                ->map(static fn ($type): string => trim(Str::upper((string)$type)))
                ->filter()
                ->values()
                ->all();
            $configuredTypes = collect($section['question_types'] ?? [])
                ->map(static fn ($type): string => trim(Str::upper((string)$type)))
                ->filter()
                ->values()
                ->all();

            if (!empty($requiredTypes) && !empty($configuredTypes) && empty(array_intersect($requiredTypes, $configuredTypes))) {
                throw ValidationException::withMessages([
                    'sections_json' => "Section {$sectionCode} cần chứa ít nhất một loại câu hỏi phù hợp với khung {$frameworkCode}.",
                ]);
            }
        }
    }

    /**
     * Get language framework section rules.
     *
     * @return array<string, array<string, array{label: string, allow_extra_sections: bool, sections: array<string, array{bucket: string, requires_any_types?: array<int, string>}>}>>
     */
    public function getLanguageFrameworkSectionRules(): array
    {
        $manualWritingTypes = ['TL_NGAN', 'TL_DAI', 'DICH_CAU', 'DICH_DOAN', 'VIET_LAI_CAU', 'GHI_AM', 'TAI_FILE'];

        return [
            'en' => [
                'internal_standard' => [
                    'label' => 'Chuẩn nội bộ tiếng Anh',
                    'allow_extra_sections' => false,
                    'sections' => [
                        'listening' => ['bucket' => 'objective', 'requires_any_types' => ['AUDIO_TRAC_NGHIEM']],
                        'reading' => ['bucket' => 'objective'],
                        'writing' => ['bucket' => 'manual', 'requires_any_types' => $manualWritingTypes],
                    ],
                ],
                'toeic_like' => [
                    'label' => 'TOEIC-like',
                    'allow_extra_sections' => false,
                    'sections' => [
                        'part1' => ['bucket' => 'objective', 'requires_any_types' => ['AUDIO_TRAC_NGHIEM']],
                        'part2' => ['bucket' => 'objective', 'requires_any_types' => ['AUDIO_TRAC_NGHIEM']],
                        'part3_4' => ['bucket' => 'objective', 'requires_any_types' => ['AUDIO_TRAC_NGHIEM']],
                        'part5' => ['bucket' => 'objective'],
                        'part6_7' => ['bucket' => 'objective'],
                    ],
                ],
            ],
            'ja' => [
                'internal_standard' => [
                    'label' => 'Chuẩn nội bộ tiếng Nhật',
                    'allow_extra_sections' => false,
                    'sections' => [
                        'vocabulary' => ['bucket' => 'objective'],
                        'grammar' => ['bucket' => 'objective'],
                        'reading' => ['bucket' => 'objective'],
                        'writing' => ['bucket' => 'manual', 'requires_any_types' => $manualWritingTypes],
                    ],
                ],
                'jlpt_like' => [
                    'label' => 'JLPT-like',
                    'allow_extra_sections' => false,
                    'sections' => [
                        'moji_goi' => ['bucket' => 'objective'],
                        'bunpou' => ['bucket' => 'objective'],
                        'dokkai' => ['bucket' => 'objective'],
                        'choukai' => ['bucket' => 'objective', 'requires_any_types' => ['AUDIO_TRAC_NGHIEM']],
                    ],
                ],
                'jft_like' => [
                    'label' => 'JFT-like',
                    'allow_extra_sections' => false,
                    'sections' => [
                        'jft_moji_goi' => ['bucket' => 'objective'],
                        'jft_kaiwa' => ['bucket' => 'objective'],
                        'jft_choukai' => ['bucket' => 'objective', 'requires_any_types' => ['AUDIO_TRAC_NGHIEM', 'AUDIO_CHON_TRANH']],
                        'jft_dokkai' => ['bucket' => 'objective'],
                    ],
                ],
            ],
            'ko' => [
                'internal_standard' => [
                    'label' => 'Chuẩn nội bộ tiếng Hàn',
                    'allow_extra_sections' => false,
                    'sections' => [
                        'vocabulary_grammar' => ['bucket' => 'objective'],
                        'reading' => ['bucket' => 'objective'],
                        'listening' => ['bucket' => 'objective', 'requires_any_types' => ['AUDIO_TRAC_NGHIEM']],
                        'writing' => ['bucket' => 'manual', 'requires_any_types' => $manualWritingTypes],
                    ],
                ],
                'topik_like' => [
                    'label' => 'TOPIK-like',
                    'allow_extra_sections' => false,
                    'sections' => [
                        'topik_listening' => ['bucket' => 'objective', 'requires_any_types' => ['AUDIO_TRAC_NGHIEM']],
                        'topik_writing' => ['bucket' => 'manual', 'requires_any_types' => $manualWritingTypes],
                        'topik_reading' => ['bucket' => 'objective'],
                    ],
                ],
            ],
            'zh' => [
                'internal_standard' => [
                    'label' => 'Chuẩn nội bộ tiếng Trung',
                    'allow_extra_sections' => false,
                    'sections' => [
                        'hanzi_pinyin' => ['bucket' => 'objective'],
                        'listening' => ['bucket' => 'objective', 'requires_any_types' => ['AUDIO_TRAC_NGHIEM']],
                        'reading' => ['bucket' => 'objective'],
                        'writing' => ['bucket' => 'manual', 'requires_any_types' => $manualWritingTypes],
                    ],
                ],
                'hsk_like' => [
                    'label' => 'HSK-like',
                    'allow_extra_sections' => false,
                    'sections' => [
                        'hsk_listening' => ['bucket' => 'objective', 'requires_any_types' => ['AUDIO_TRAC_NGHIEM']],
                        'hsk_reading' => ['bucket' => 'objective'],
                        'hsk_writing' => ['bucket' => 'manual', 'requires_any_types' => $manualWritingTypes],
                    ],
                ],
            ],
        ];
    }

    /**
     * Get the resolved language framework section rule for an optional level code.
     *
     * @param string $languageCode
     * @param string $frameworkCode
     * @param string|null $levelCode
     *
     * @return array|null
     */
    public function getLanguageFrameworkSectionRule(string $languageCode, string $frameworkCode, ?string $levelCode = null): ?array
    {
        $frameworkRule = $this->getLanguageFrameworkSectionRules()[$languageCode][$frameworkCode] ?? null;

        if (!$frameworkRule) {
            return null;
        }

        $normalizedLevel = Str::lower(trim((string)$levelCode));
        $manualWritingTypes = ['TL_NGAN', 'TL_DAI', 'DICH_CAU', 'DICH_DOAN', 'VIET_LAI_CAU', 'SHORT_ANSWER', 'LONG_ANSWER', 'ESSAY'];
        $structuredWritingTypes = ['KEO_THA_CHU', 'DIEN_KHYET', 'CHON_TU_DROP'];

        if ('ko' === $languageCode && 'topik_like' === $frameworkCode) {
            if ('topik1' === $normalizedLevel) {
                $frameworkRule['label'] = 'TOPIK-like (TOPIK I)';
                $frameworkRule['sections'] = [
                    'topik_listening' => ['bucket' => 'objective', 'requires_any_types' => ['AUDIO_TRAC_NGHIEM']],
                    'topik_reading' => ['bucket' => 'objective'],
                ];
            } else {
                $frameworkRule['label'] = 'TOPIK-like (TOPIK II)';
                $frameworkRule['sections'] = [
                    'topik_listening' => ['bucket' => 'objective', 'requires_any_types' => ['AUDIO_TRAC_NGHIEM']],
                    'topik_writing' => ['bucket' => 'manual', 'requires_any_types' => $manualWritingTypes],
                    'topik_reading' => ['bucket' => 'objective'],
                ];
            }
        }

        if ('zh' === $languageCode && 'hsk_like' === $frameworkCode) {
            if (in_array($normalizedLevel, ['hsk1', 'hsk2'], true)) {
                $frameworkRule['label'] = 'HSK-like (HSK 1-2)';
                $frameworkRule['sections'] = [
                    'hsk_listening' => ['bucket' => 'objective', 'requires_any_types' => ['AUDIO_TRAC_NGHIEM']],
                    'hsk_reading' => ['bucket' => 'objective'],
                ];
            } elseif (in_array($normalizedLevel, ['hsk3', 'hsk4'], true)) {
                $frameworkRule['label'] = 'HSK-like (HSK 3-4)';
                $frameworkRule['sections'] = [
                    'hsk_listening' => ['bucket' => 'objective', 'requires_any_types' => ['AUDIO_TRAC_NGHIEM']],
                    'hsk_reading' => ['bucket' => 'objective'],
                    'hsk_writing' => ['bucket' => 'objective', 'requires_any_types' => $structuredWritingTypes],
                ];
            } else {
                $frameworkRule['label'] = 'HSK-like (HSK 5-6)';
                $frameworkRule['sections'] = [
                    'hsk_listening' => ['bucket' => 'objective', 'requires_any_types' => ['AUDIO_TRAC_NGHIEM']],
                    'hsk_reading' => ['bucket' => 'objective'],
                    'hsk_writing' => ['bucket' => 'manual', 'requires_any_types' => $manualWritingTypes],
                ];
            }
        }

        if ('ja' === $languageCode && 'jlpt_like' === $frameworkCode) {
            if (in_array($normalizedLevel, ['n5', 'n4', 'n3'], true)) {
                $frameworkRule['label'] = 'JLPT-like (' . Str::upper($normalizedLevel) . ')';
                $frameworkRule['sections'] = [
                    'jlpt_moji_goi' => ['bucket' => 'objective'],
                    'jlpt_bunpou_dokkai' => ['bucket' => 'objective'],
                    'jlpt_choukai' => ['bucket' => 'objective', 'requires_any_types' => ['AUDIO_TRAC_NGHIEM', 'AUDIO_CHON_TRANH']],
                ];
            } elseif (in_array($normalizedLevel, ['n2', 'n1'], true)) {
                $frameworkRule['label'] = 'JLPT-like (' . Str::upper($normalizedLevel) . ')';
                $frameworkRule['sections'] = [
                    'jlpt_knowledge_reading' => ['bucket' => 'objective'],
                    'jlpt_choukai' => ['bucket' => 'objective', 'requires_any_types' => ['AUDIO_TRAC_NGHIEM', 'AUDIO_CHON_TRANH']],
                ];
            }
        }

        return $frameworkRule;
    }

    /**
     * Get supported level codes grouped by language.
     *
     * @return array<string, array<int, string>>
     */
    public function getLanguageLevelCodes(): array
    {
        return [
            'en' => ['starter', 'elementary', 'intermediate', 'upper_intermediate', 'advanced'],
            'ja' => ['n5', 'n4', 'n3', 'n2', 'n1', KiemTraCuoiHocPhanConstants::JFT_LEVEL_CODE],
            'ko' => ['topik1', 'topik2', 'beginner', 'intermediate', 'advanced'],
            'zh' => ['hsk1', 'hsk2', 'hsk3', 'hsk4', 'hsk5', 'hsk6'],
        ];
    }

    /**
     * Get supported level codes grouped by language and framework.
     *
     * @return array<string, array<string, array<int, string>>>
     */
    public function getLanguageFrameworkLevelRules(): array
    {
        return [
            'en' => [
                'toeic_like' => ['starter', 'elementary', 'intermediate', 'upper_intermediate', 'advanced'],
            ],
            'ja' => [
                'jlpt_like' => ['n5', 'n4', 'n3', 'n2', 'n1'],
                'jft_like' => [KiemTraCuoiHocPhanConstants::JFT_LEVEL_CODE],
            ],
            'ko' => [
                'topik_like' => ['topik1', 'topik2'],
            ],
            'zh' => [
                'hsk_like' => ['hsk1', 'hsk2', 'hsk3', 'hsk4', 'hsk5', 'hsk6'],
            ],
        ];
    }
}
