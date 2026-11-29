<?php

namespace App\Services\Center;

use App\Constants\CenterCertificateTemplateConstants;
use App\Constants\CenterProgramConstants;
use App\Constants\CenterProgramRulesConstants;
use App\Repository\Center\AdminCertTemplateRepository;
use App\Repository\Center\ChuongTrinhRepository;
use Illuminate\Validation\ValidationException;

class ProgramLearningRulesService
{
    public function __construct(
        private readonly ChuongTrinhRepository $chuongTrinhRepository,
        private readonly AdminCertTemplateRepository $certTemplateRepository
    ) {
    }

    /**
     * Build learning rules accordion data for program detail views.
     *
     * @param object $program
     *
     * @return array
     */
    public function getLearningRulesData(object $program): array
    {
        $completionConfig = $this->completionConfigForProgram($program);
        $sections = [
            $this->buildSection(
                CenterProgramRulesConstants::SECTION_REGISTRATION_KEY,
                CenterProgramRulesConstants::SECTION_REGISTRATION_TITLE,
                [
                    $this->buildBlock(
                        CenterProgramRulesConstants::BLOCK_REGISTRATION_CONDITION_TITLE,
                        $this->chuongTrinhRepository->getProgramFieldText(
                            $program,
                            CenterProgramConstants::COLUMN_QUY_DINH_DANG_KY
                        ),
                        CenterProgramRulesConstants::DEFAULT_REGISTRATION_CONDITION_LINES
                    ),
                    $this->buildBlock(
                        CenterProgramRulesConstants::BLOCK_REGISTRATION_DEADLINE_TITLE,
                        null,
                        CenterProgramRulesConstants::DEFAULT_REGISTRATION_DEADLINE_LINES
                    ),
                    $this->buildBlock(
                        CenterProgramRulesConstants::BLOCK_REGISTRATION_GUIDE_TITLE,
                        null,
                        CenterProgramRulesConstants::DEFAULT_REGISTRATION_GUIDE_LINES
                    ),
                ],
                true
            ),
            $this->buildSection(
                CenterProgramRulesConstants::SECTION_REQUIREMENTS_KEY,
                CenterProgramRulesConstants::SECTION_REQUIREMENTS_TITLE,
                $this->buildRequirementBlocks($program, $completionConfig)
            ),
            $this->buildSection(
                CenterProgramRulesConstants::SECTION_GRADUATION_KEY,
                CenterProgramRulesConstants::SECTION_GRADUATION_TITLE,
                $this->buildGraduationBlocks($program, $completionConfig)
            ),
        ];

        return [
            'learningRulesSections' => $sections,
            'learningRulesPartial' => CenterProgramConstants::VIEW_LEARNING_RULES_PARTIAL,
            'learningRulesEmptyMessage' => CenterProgramRulesConstants::EMPTY_MESSAGE,
            'learningRulesOpenClass' => CenterProgramRulesConstants::ITEM_OPEN_CLASS,
        ];
    }

    /**
     * Get reusable completion configurations for the program form.
     *
     * @return array
     */
    public function completionConfigOptions(): array
    {
        return $this->chuongTrinhRepository->getProgramCompletionConfigs()
            ->map(fn (object $config): array => $this->formatCompletionConfig($config))->all();
    }

    /**
     * Create a reusable completion configuration.
     *
     * @param array $data
     *
     * @return array
     */
    public function createCompletionConfig(array $data): array
    {
        $config = $this->chuongTrinhRepository->createProgramCompletionConfig([
            'name' => trim($data['name']),
            'program_line' => $data['program_line'],
            'attendance_percent' => array_key_exists('attendance_percent', $data) ? (int)$data['attendance_percent'] : null,
            'homework_percent' => array_key_exists('homework_percent', $data) ? (int)$data['homework_percent'] : null,
            'midterm_percent' => array_key_exists('midterm_percent', $data) ? (int)$data['midterm_percent'] : null,
            'final_percent' => array_key_exists('final_percent', $data) ? (int)$data['final_percent'] : null,
        ]);

        return $this->formatCompletionConfig($config);
    }

    /**
     * Verify the selected completion configuration exists.
     *
     * @param int|null $id
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function validateCompletionConfigSelection(?int $id): void
    {
        if (null === $id) {
            return;
        }

        if (!$this->chuongTrinhRepository->findProgramCompletionConfig($id)) {
            throw ValidationException::withMessages([
                'completion_config_id' => 'Cấu hình điều kiện hoàn thành không tồn tại. Vui lòng chọn lại.',
            ]);
        }
    }

    /**
     * Resolve the completion configuration selected by a program.
     *
     * @param object $program
     *
     * @return array|null
     */
    public function completionConfigForProgram(object $program): ?array
    {
        $id = (int)($program->completion_config_id ?? 0);

        if ($id <= 0) {
            return null;
        }

        $config = $this->chuongTrinhRepository->findProgramCompletionConfig($id);

        return $config ? $this->formatCompletionConfig($config) : null;
    }

    /**
     * Build requirement blocks for devices, browser, and attendance.
     *
     * @param object $program
     * @param array|null $completionConfig
     *
     * @return array
     */
    private function buildRequirementBlocks(object $program, ?array $completionConfig): array
    {
        $blocks = [
            $this->buildBlock(
                CenterProgramRulesConstants::BLOCK_REQUIREMENTS_DEVICE_TITLE,
                $this->chuongTrinhRepository->getRequirementsText($program),
                CenterProgramRulesConstants::DEFAULT_REQUIREMENTS_DEVICE_LINES
            ),
            $this->buildBlock(
                CenterProgramRulesConstants::BLOCK_REQUIREMENTS_BROWSER_TITLE,
                null,
                CenterProgramRulesConstants::DEFAULT_REQUIREMENTS_BROWSER_LINES
            ),
        ];

        if (null === $completionConfig || !empty($completionConfig['requirement_lines'])) {
            $blocks[] = $this->buildBlock(
                $completionConfig['requirement_title'] ?? CenterProgramRulesConstants::BLOCK_REQUIREMENTS_ATTENDANCE_TITLE,
                null,
                $completionConfig['requirement_lines'] ?? $this->defaultAttendanceLines($program)
            );
        }

        return $blocks;
    }

    /**
     * Build graduation blocks for certificate, exam, homework, and tuition.
     *
     * @param object $program
     * @param array|null $completionConfig
     *
     * @return array
     */
    private function buildGraduationBlocks(object $program, ?array $completionConfig): array
    {
        if (null !== $completionConfig) {
            $blocks = [
                $this->buildCertificateBlock($program),
                $this->buildBlock('Điều kiện điểm bài thi — ' . $completionConfig['name'], null, $completionConfig['lines']),
            ];
            $note = $this->chuongTrinhRepository->getProgramFieldText(
                $program,
                CenterProgramConstants::COLUMN_DIEU_KIEN_TOT_NGHIEP
            );

            if ('' !== trim((string)$note)) {
                $blocks[] = $this->buildBlock('Điều kiện tốt nghiệp', $note, []);
            }

            $blocks[] = $this->buildBlock('Học phí', null, [
                sprintf('Hoàn tất %d%% nghĩa vụ học phí.', CenterProgramRulesConstants::DEFAULT_TUITION_COMPLETION_PERCENT),
            ]);

            return $blocks;
        }

        return [
            $this->buildCertificateBlock($program),
            $this->buildBlock(
                CenterProgramRulesConstants::BLOCK_GRADUATION_EXAM_SCORE_TITLE,
                $this->chuongTrinhRepository->getProgramFieldText(
                    $program,
                    CenterProgramConstants::COLUMN_DIEU_KIEN_TOT_NGHIEP
                ),
                $this->defaultExamScoreLines()
            ),
            $this->buildBlock(
                CenterProgramRulesConstants::BLOCK_GRADUATION_HOMEWORK_TITLE,
                null,
                $this->defaultHomeworkCompletionLines()
            ),
            $this->buildBlock(
                CenterProgramRulesConstants::BLOCK_GRADUATION_TUITION_ATTENDANCE_TITLE,
                null,
                $this->defaultTuitionAttendanceLines()
            ),
        ];
    }

    /**
     * Build certificate outcome block with optional template preview.
     *
     * @param object $program
     *
     * @return array
     */
    private function buildCertificateBlock(object $program): array
    {
        $certName = trim((string)(
            $this->chuongTrinhRepository->getProgramFieldText(
                $program,
                CenterProgramConstants::COLUMN_CERT_NAME
            ) ?? ''
        ));

        if ('' === $certName) {
            $certName = CenterProgramRulesConstants::CERTIFICATE_DEFAULT_NAME;
        }

        $block = $this->buildBlock(
            CenterProgramRulesConstants::BLOCK_GRADUATION_CERTIFICATE_TITLE,
            null,
            [
                sprintf(CenterProgramRulesConstants::CERTIFICATE_OUTCOME_LINE, $certName),
            ]
        );

        return array_merge($block, $this->resolveCertificatePreview($program));
    }

    /**
     * Resolve certificate template preview display data.
     *
     * @param object $program
     *
     * @return array
     */
    private function resolveCertificatePreview(object $program): array
    {
        $templateId = (int)(
            $this->chuongTrinhRepository->getProgramFieldText(
                $program,
                CenterProgramConstants::COLUMN_CERT_TEMPLATE_ID
            ) ?? 0
        );

        if ($templateId <= 0) {
            return $this->emptyCertificatePreview();
        }

        $template = $this->certTemplateRepository->findTemplatePreview($templateId);
        $previewUrl = trim((string)($template->template_file_path ?? ''));

        if ('' === $previewUrl) {
            return $this->emptyCertificatePreview();
        }

        return [
            'showPreview' => true,
            'hasPreviewFile' => true,
            'previewUrl' => $previewUrl,
            'previewLabel' => CenterProgramRulesConstants::CERTIFICATE_PREVIEW_LABEL,
            'previewName' => $template->template_file_name ?: $template->ten,
            'previewIsImage' => $this->isImagePreview(
                $template->template_file_mime ?? null,
                $previewUrl
            ),
        ];
    }

    /**
     * Build empty certificate preview payload.
     *
     * @return array
     */
    private function emptyCertificatePreview(): array
    {
        return [
            'showPreview' => true,
            'hasPreviewFile' => false,
            'previewUrl' => null,
            'previewLabel' => CenterProgramRulesConstants::CERTIFICATE_PREVIEW_EMPTY,
            'previewName' => null,
            'previewIsImage' => false,
        ];
    }

    /**
     * Check whether a certificate preview should render as an image.
     *
     * @param string|null $mime
     * @param string $path
     *
     * @return bool
     */
    private function isImagePreview(?string $mime, string $path): bool
    {
        if (is_string($mime) && str_starts_with($mime, CenterCertificateTemplateConstants::IMAGE_MIME_PREFIX)) {
            return true;
        }

        $extension = strtolower(pathinfo(parse_url($path, PHP_URL_PATH) ?: $path, PATHINFO_EXTENSION));

        return in_array($extension, CenterCertificateTemplateConstants::IMAGE_EXTENSIONS, true);
    }

    /**
     * Build one accordion section.
     *
     * @param string $key
     * @param string $title
     * @param array $blocks
     * @param bool $isOpen
     *
     * @return array
     */
    private function buildSection(
        string $key,
        string $title,
        array $blocks,
        bool $isOpen = false
    ): array {
        return [
            'key' => $key,
            'title' => $title,
            'isOpen' => $isOpen,
            'itemClass' => $isOpen ? CenterProgramRulesConstants::ITEM_OPEN_CLASS : '',
            'blocks' => $blocks,
        ];
    }

    /**
     * Build one content block inside a section.
     *
     * @param string $title
     * @param string|null $rawText
     * @param array $defaultLines
     *
     * @return array
     */
    private function buildBlock(
        string $title,
        ?string $rawText,
        array $defaultLines
    ): array {
        return [
            'title' => $title,
            'lines' => $this->toDisplayLines($rawText, $defaultLines),
            'showPreview' => false,
            'hasPreviewFile' => false,
            'previewUrl' => null,
            'previewLabel' => null,
            'previewName' => null,
            'previewIsImage' => false,
        ];
    }

    /**
     * Convert raw text into display lines with defaults.
     *
     * @param string|null $rawText
     * @param array $defaultLines
     *
     * @return array
     */
    private function toDisplayLines(?string $rawText, array $defaultLines): array
    {
        $text = trim((string)$rawText);

        if ('' === $text) {
            return array_values($defaultLines);
        }

        $lines = preg_split('/\r\n|\r|\n/', $text) ?: [];
        $lines = array_values(array_filter(
            array_map(static fn ($line) => trim((string)preg_replace('/^Chứng chỉ đạt được:\s*/u', '', (string)$line)), $lines),
            static fn ($line) => '' !== $line
        ));

        return [] !== $lines ? $lines : array_values($defaultLines);
    }

    /**
     * Build default attendance requirement lines.
     *
     * @param object $program
     *
     * @return array
     */
    private function defaultAttendanceLines(object $program): array
    {
        $lines = [
            sprintf(
                CenterProgramRulesConstants::ATTENDANCE_REQUIREMENT_LINE,
                CenterProgramRulesConstants::DEFAULT_LIVE_ATTENDANCE_PERCENT,
                CenterProgramRulesConstants::DEFAULT_HOMEWORK_PASS_PERCENT
            ),
        ];

        $maxAbsent = (int)(
            $this->chuongTrinhRepository->getProgramFieldText(
                $program,
                CenterProgramConstants::COLUMN_SO_BUOI_NGHI_TOI_DA
            ) ?? 0
        );

        if ($maxAbsent > 0) {
            $lines[] = sprintf(
                CenterProgramRulesConstants::MAX_ABSENT_LINE,
                $maxAbsent
            );
        }

        return $lines;
    }

    /**
     * Build default exam score graduation lines.
     *
     * @return array
     */
    private function defaultExamScoreLines(): array
    {
        return [
            sprintf(
                CenterProgramRulesConstants::EXAM_SCORE_LINE,
                CenterProgramRulesConstants::DEFAULT_MIN_EXAM_SCORE
            ),
        ];
    }

    /**
     * Build default homework completion graduation lines.
     *
     * @return array
     */
    private function defaultHomeworkCompletionLines(): array
    {
        return [
            sprintf(
                CenterProgramRulesConstants::HOMEWORK_COMPLETION_LINE,
                CenterProgramRulesConstants::DEFAULT_HOMEWORK_PASS_PERCENT
            ),
        ];
    }

    /**
     * Build default tuition and attendance graduation lines.
     *
     * @return array
     */
    private function defaultTuitionAttendanceLines(): array
    {
        return [
            sprintf(
                CenterProgramRulesConstants::TUITION_ATTENDANCE_LINE,
                CenterProgramRulesConstants::DEFAULT_TUITION_COMPLETION_PERCENT
            ),
        ];
    }

    /**
     * Format a saved completion configuration for forms and detail views.
     *
     * @param object $config
     *
     * @return array
     */
    private function formatCompletionConfig(object $config): array
    {
        $requirementLines = [];

        if (null !== $config->attendance_percent) {
            $requirementLines[] = sprintf('Tham dự tối thiểu %d%% thời lượng các buổi học.', $config->attendance_percent);
        }

        if (null !== $config->homework_percent) {
            $requirementLines[] = sprintf('Hoàn thành %d%% số bài tập về nhà được giao.', $config->homework_percent);
        }

        $lines = $requirementLines;

        if (null !== $config->midterm_percent) {
            $lines[] = sprintf('Điểm bài thi giữa kỳ đạt trên %d%%.', $config->midterm_percent);
        }

        if (null !== $config->final_percent) {
            $lines[] = sprintf('Điểm bài thi cuối kỳ đạt trên %d%%.', $config->final_percent);
        }

        $requirementTitle = null;

        if (null !== $config->attendance_percent && null !== $config->homework_percent) {
            $requirementTitle = 'Chuyên cần và bài tập về nhà';
        } elseif (null !== $config->attendance_percent) {
            $requirementTitle = 'Quy định chuyên cần';
        } elseif (null !== $config->homework_percent) {
            $requirementTitle = 'Bài tập về nhà';
        }

        return [
            'id' => (int)$config->id,
            'name' => $config->name,
            'value' => (string)$config->id,
            'label' => $config->name,
            'program_line' => $config->program_line,
            'attendance_percent' => $config->attendance_percent,
            'homework_percent' => $config->homework_percent,
            'midterm_percent' => $config->midterm_percent,
            'final_percent' => $config->final_percent,
            'lines' => $lines,
            'requirement_lines' => $requirementLines,
            'requirement_title' => $requirementTitle,
        ];
    }
}
