<?php

namespace Tests\Unit\Imports;

use App\Imports\QuestionGroupImport;
use Illuminate\Http\UploadedFile;
use InvalidArgumentException;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class QuestionGroupImportTest extends TestCase
{
    /**
     * Group child questions by their parent code.
     *
     * @return void
     */
    public function testGroupsChildQuestionsByParentCode(): void
    {
        $file = $this->makeCsv([
            $this->headers(),
            $this->questionRow([ 'Nhóm đọc 01', 'Passage 01', '2',
                'Câu 1?', 'CHON_MOT', 'de', 'A1', 'B1',
                '', '', '', '', '', '', 'A', '',
            ]),
            $this->questionRow([ '', '', '',
                'Câu 2?', 'CHON_NHIEU', 'trung_binh', 'A2', 'B2',
                'C2', '', '', '', '', '', 'A,C', 'Giải thích',
            ]),
            $this->questionRow([ 'Nhóm đọc 02', 'Passage 02', '1',
                'Câu 3?', 'CHON_MOT', 'kho', 'A3', 'B3',
                '', '', '', '', '', '', 'B', '',
            ]),
        ]);

        $result = (new QuestionGroupImport())->parse($file, 12, 34);

        self::assertCount(2, $result['groups']);
        self::assertCount(2, $result['groups'][0]['questions']);
        self::assertSame(12, $result['groups'][0]['info']['monhoc_id']);
        self::assertSame(34, $result['groups'][0]['questions'][0]['category_id']);
        self::assertSame(['A', 'C'], $result['groups'][0]['questions'][1]['correct_letters']);
        self::assertSame([], $result['errors']);
    }

    /**
     * Report invalid child rows without dropping valid groups.
     *
     * @return void
     */
    public function testReportsInvalidRowsAndKeepsValidQuestions(): void
    {
        $file = $this->makeCsv([
            $this->headers(),
            $this->questionRow([ 'Nhóm đọc 01', 'Passage 01', '1',
                'Câu hợp lệ?', 'CHON_MOT', 'de', 'A', 'B',
                '', '', '', '', '', '', 'A', '',
            ]),
            $this->questionRow([ '', '', '',
                'Câu lỗi?', 'CHON_MOT', 'de', 'Chỉ một đáp án', '',
                '', '', '', '', '', '', 'A', '',
            ]),
        ]);

        $result = (new QuestionGroupImport())->parse($file, null, null);

        self::assertCount(1, $result['groups']);
        self::assertCount(1, $result['groups'][0]['questions']);
        self::assertSame(3, $result['errors'][0]['row']);
        self::assertSame(
            'Câu hỏi lựa chọn phải có ít nhất 2 đáp án.',
            $result['errors'][0]['reason']
        );
    }

    /**
     * Create a template that can be parsed again.
     *
     * @return void
     */
    public function testCreatesParseableTemplate(): void
    {
        $import = new QuestionGroupImport();
        $path = $import->createTemplate();
        $file = new UploadedFile(
            $path,
            'mau-import-cau-hoi-nhom.xlsx',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            null,
            true
        );

        $result = $import->parse($file, 10, 20);

        self::assertFileExists($path);
        $spreadsheet = IOFactory::load($path);
        $headers = $spreadsheet->getActiveSheet()->rangeToArray('A1:P1')[0];
        self::assertNotNull($spreadsheet->getSheetByName('Hướng dẫn'));
        self::assertNotContains('ma_nhom', $headers);
        self::assertNotContains('monhoc_id', $headers);
        self::assertNotContains('category_id', $headers);
        self::assertCount(1, $result['groups']);
        self::assertCount(2, $result['groups'][0]['questions']);
        unlink($path);
    }

    /**
     * Use the category selected on the form for every imported child question.
     *
     * @return void
     */
    public function testUsesDefaultCategoryForEveryQuestion(): void
    {
        $file = $this->makeCsv([
            $this->headers(),
            $this->questionRow([ 'Nhóm đọc 01', 'Passage 01', '2',
                'Câu 1?', 'CHON_MOT', 'de', 'A1', 'B1',
                '', '', '', '', '', '', 'A', '',
            ]),
            $this->questionRow([ '', '', '',
                'Câu 2?', 'CHON_MOT', 'de', 'A2', 'B2',
                '', '', '', '', '', '', 'B', '',
            ]),
        ]);

        $result = (new QuestionGroupImport())->parse($file, null, 99);

        self::assertSame(99, $result['groups'][0]['questions'][0]['category_id']);
        self::assertSame(99, $result['groups'][0]['questions'][1]['category_id']);
    }

    /**
     * Return detailed row errors when a file has no valid questions.
     *
     * @return void
     */
    public function testReturnsDetailedErrorsWhenEveryQuestionIsInvalid(): void
    {
        $file = $this->makeCsv([
            $this->headers(),
            $this->questionRow([ 'Nhóm đọc 01', 'Passage 01', '1',
                'Câu lỗi?', 'CHON_MOT', 'de', 'Chỉ một đáp án', '',
                '', '', '', '', '', '', 'A', '',
            ]),
        ]);

        $result = (new QuestionGroupImport())->parse($file, null, null);

        self::assertSame([], $result['groups']);
        self::assertSame(2, $result['errors'][0]['row']);
        self::assertSame(
            'Câu hỏi lựa chọn phải có ít nhất 2 đáp án.',
            $result['errors'][0]['reason']
        );
    }

    /**
     * Accept a parent-only row and attach following questions to it.
     *
     * @return void
     */
    public function testAcceptsAParentOnlyDeclarationRow(): void
    {
        $file = $this->makeCsv([
            $this->headers(),
            $this->questionRow([ 'Nhóm đọc 01', 'Passage 01', '1',
                '', '', '', '', '', '', '', '', '', '', '', '', '',
            ]),
            $this->questionRow([ '', '', '',
                'Câu 1?', 'CHON_MOT', 'de', 'A', 'B',
                '', '', '', '', '', '', 'A', '',
            ]),
        ]);

        $result = (new QuestionGroupImport())->parse($file, null, null);

        self::assertCount(1, $result['groups']);
        self::assertCount(1, $result['groups'][0]['questions']);
        self::assertNull($result['groups'][0]['questions'][0]['category_id']);
        self::assertSame([], $result['errors']);
    }

    /**
     * Reject malformed group values instead of silently using defaults.
     *
     * @return void
     */
    public function testRejectsMalformedGroupValues(): void
    {
        $file = $this->makeCsv([
            $this->headers(),
            $this->questionRow([ 'Nhóm đọc 01', 'Passage 01', 'hai',
                'Câu 1?', 'CHON_MOT', 'de', 'A', 'B',
                '', '', '', '', '', '', 'A', '',
            ]),
        ]);

        $result = (new QuestionGroupImport())->parse($file, 10, 20);

        self::assertSame([], $result['groups']);
        self::assertSame('Trộn câu phải là số nguyên không âm.', $result['errors'][0]['reason']);
    }

    /**
     * Reject unsupported question type and difficulty values.
     *
     * @return void
     */
    public function testRejectsUnsupportedQuestionMetadata(): void
    {
        $file = $this->makeCsv([
            $this->headers(),
            $this->questionRow([ 'Nhóm đọc 01', 'Passage 01', '1',
                'Câu sai loại?', 'LOAI_LA', 'rat_kho', 'A', 'B',
                '', '', '', '', '', '', 'A', '',
            ]),
        ]);

        $result = (new QuestionGroupImport())->parse($file, null, null);

        self::assertSame([], $result['groups']);
        self::assertStringContainsString('Loại câu hỏi không hợp lệ', $result['errors'][0]['reason']);
    }

    /**
     * Enforce strict answer rules for each choice question type.
     *
     * @return void
     */
    public function testEnforcesStrictAnswerRules(): void
    {
        $file = $this->makeCsv([
            $this->headers(),
            $this->questionRow([ 'Nhóm đọc 01', 'Passage 01', '3',
                'Chọn một nhưng có hai đáp án đúng?', 'CHON_MOT', 'de', 'A', 'B',
                '', '', '', '', '', '', 'A,B', '',
            ]),
            $this->questionRow([ '', '', '',
                'Chọn nhiều nhưng chỉ một đáp án đúng?', 'CHON_NHIEU', 'de', 'A', 'B',
                '', '', '', '', '', '', 'A', '',
            ]),
            $this->questionRow([ '', '', '',
                'Bỏ trống đáp án B?', 'CHON_MOT', 'de', 'A', '',
                'C', '', '', '', '', '', 'C', '',
            ]),
            $this->questionRow([ '', '', '',
                'Đáp án bị trùng?', 'CHON_MOT', 'de', 'Giống nhau', 'Giống nhau',
                '', '', '', '', '', '', 'A', '',
            ]),
        ]);

        $result = (new QuestionGroupImport())->parse($file, null, null);
        $reasons = array_column($result['errors'], 'reason');

        self::assertContains('Câu hỏi chọn một phải có đúng 1 đáp án đúng.', $reasons);
        self::assertContains('Câu hỏi chọn nhiều phải có ít nhất 2 đáp án đúng.', $reasons);
        self::assertContains('Các đáp án phải liên tục từ A, không được bỏ trống đáp án ở giữa.', $reasons);
        self::assertContains('Nội dung các đáp án không được trùng nhau.', $reasons);
    }

    /**
     * Report the exact required column missing from the header.
     *
     * @return void
     */
    public function testRejectsAFileMissingARequiredColumn(): void
    {
        $file = $this->makeCsv([
            ['ten_nhom', 'loai_cau_hoi', 'dap_an_a', 'dap_an_b', 'dap_an_dung'],
            ['Nhóm đọc 01', 'CHON_MOT', 'A', 'B', 'A'],
        ]);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Thiếu cột bắt buộc: noi_dung_cau_hoi.');

        (new QuestionGroupImport())->parse($file, null, null);
    }

    /**
     * Apply defaults when optional columns are absent.
     *
     * @return void
     */
    public function testAcceptsAFileWithoutOptionalColumns(): void
    {
        $file = $this->makeCsv([
            ['ten_nhom', 'noi_dung_cau_hoi', 'loai_cau_hoi'],
            ['Nhóm tối giản', 'Câu hỏi tự luận tối giản?', 'TL_NGAN'],
        ]);

        $result = (new QuestionGroupImport())->parse($file, null, null);

        self::assertCount(1, $result['groups']);
        self::assertSame('', $result['groups'][0]['info']['tieu_de']);
        self::assertSame(0, $result['groups'][0]['info']['so_cau_tron']);
        self::assertSame('TL_NGAN', $result['groups'][0]['questions'][0]['loai_cau_hoi']);
        self::assertSame('de', $result['groups'][0]['questions'][0]['do_kho']);
        self::assertSame([], $result['errors']);
    }

    /**
     * Group repeated declarations by their group name.
     *
     * @return void
     */
    public function testGroupsRepeatedRowsByGroupName(): void
    {
        $file = $this->makeCsv([
            $this->headers(),
            $this->questionRow([ 'Nhóm theo tên', '', '0',
                'Câu thứ nhất?', 'CHON_MOT', '', 'A', 'B',
                '', '', '', '', '', '', 'A', '',
            ]),
            $this->questionRow([ 'Nhóm theo tên', '', '',
                'Câu thứ hai?', 'TL_NGAN', '', '', '',
                '', '', '', '', '', '', '', '',
            ]),
        ]);

        $result = (new QuestionGroupImport())->parse($file, null, null);

        self::assertCount(1, $result['groups']);
        self::assertCount(2, $result['groups'][0]['questions']);
        self::assertSame([], $result['errors']);
    }

    /**
     * Ignore subject and category columns from the uploaded file.
     *
     * @return void
     */
    public function testIgnoresSubjectAndCategoryColumnsFromFile(): void
    {
        $headers = $this->headers();
        array_splice($headers, 2, 0, ['monhoc_id', 'category_id']);
        $row = $this->questionRow([ 'Nhóm đọc 01', '', '0',
            'Câu hỏi?', 'CHON_MOT', 'de', 'A', 'B',
            '', '', '', '', '', '', 'A', '',
        ]);
        array_splice($row, 2, 0, ['999999999', 'abc']);
        $file = $this->makeCsv([$headers, $row]);

        $result = (new QuestionGroupImport())->parse($file, 12, 34, [12], [34]);

        self::assertSame(12, $result['groups'][0]['info']['monhoc_id']);
        self::assertSame(34, $result['groups'][0]['questions'][0]['category_id']);
        self::assertSame([], $result['errors']);
    }

    /**
     * Reject question content and explanation above their limits.
     *
     * @return void
     */
    public function testRejectsQuestionAndExplanationAboveLimits(): void
    {
        $file = $this->makeCsv([
            $this->headers(),
            $this->questionRow([ 'Nhóm giới hạn', '', '0',
                str_repeat('a', 501), 'TL_NGAN', '', '', '',
                '', '', '', '', '', '', '', '',
            ]),
            $this->questionRow([ '', '', '',
                'Câu hợp lệ?', 'TL_NGAN', '', '', '',
                '', '', '', '', '', '', '', str_repeat('b', 1001),
            ]),
        ]);

        $result = (new QuestionGroupImport())->parse($file, null, null);
        $reasons = array_column($result['errors'], 'reason');

        self::assertContains('Nội dung câu hỏi không được vượt quá 500 ký tự.', $reasons);
        self::assertContains('Giải thích không được vượt quá 1.000 ký tự.', $reasons);
    }

    /**
     * Reject repeated metadata for a group name declared earlier.
     *
     * @return void
     */
    public function testRejectsRepeatedMetadataForTheSameGroupName(): void
    {
        $file = $this->makeCsv([
            $this->headers(),
            $this->questionRow([
                'Nhóm đọc 01', 'Passage 01', '1',
                'Câu hợp lệ?', 'CHON_MOT', 'de', 'A', 'B',
                '', '', '', '', '', '', 'A', '',
            ]),
            $this->questionRow([
                'Nhóm đọc 01', 'Passage khai báo lại', '',
                'Câu không hợp lệ?', 'CHON_MOT', 'de', 'A', 'B',
                '', '', '', '', '', '', 'A', '',
            ]),
        ]);

        $result = (new QuestionGroupImport())->parse($file, null, null);

        self::assertCount(1, $result['groups']);
        self::assertCount(1, $result['groups'][0]['questions']);
        self::assertStringContainsString('Thông tin nhóm đã được khai báo', $result['errors'][0]['reason']);
    }

    /**
     * Skip rows removed by the user in the import preview.
     *
     * @return void
     */
    public function testSkipsRowsRemovedFromPreview(): void
    {
        $file = $this->makeCsv([
            $this->headers(),
            $this->questionRow([ 'Nhóm đọc 01', 'Passage 01', '1',
                'Câu giữ lại?', 'CHON_MOT', 'de', 'A', 'B',
                '', '', '', '', '', '', 'A', '',
            ]),
            $this->questionRow([ '', '', '',
                'Câu đã bỏ?', 'CHON_MOT', 'de', 'A', 'B',
                '', '', '', '', '', '', 'B', '',
            ]),
        ]);

        $result = (new QuestionGroupImport())->parse($file, null, null, [], [], [3]);

        self::assertCount(1, $result['groups']);
        self::assertCount(1, $result['groups'][0]['questions']);
        self::assertSame('Câu giữ lại?', $result['groups'][0]['questions'][0]['noi_dung']);
        self::assertSame([], $result['errors']);
    }

    /**
     * Get standard import headers.
     *
     * @return array
     */
    private function headers(): array
    {
        return [
            'ten_nhom',
            'tieu_de_passage',
            'tron_cau',
            'noi_dung_cau_hoi',
            'loai_cau_hoi',
            'do_kho',
            'dap_an_a',
            'dap_an_b',
            'dap_an_c',
            'dap_an_d',
            'dap_an_e',
            'dap_an_f',
            'dap_an_g',
            'dap_an_h',
            'dap_an_dung',
            'giai_thich',
        ];
    }

    /**
     * Return a question row fixture.
     *
     * @param array $row
     *
     * @return array
     */
    private function questionRow(array $row): array
    {
        return $row;
    }

    /**
     * Create an uploaded CSV fixture.
     *
     * @param array $rows
     *
     * @return UploadedFile
     */
    private function makeCsv(array $rows): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'question-group-import-test-');
        $handle = fopen($path, 'wb');

        foreach ($rows as $row) {
            fputcsv($handle, $row);
        }

        fclose($handle);

        return new UploadedFile($path, 'question-groups.csv', 'text/csv', null, true);
    }
}
