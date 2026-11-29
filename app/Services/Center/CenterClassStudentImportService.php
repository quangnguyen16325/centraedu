<?php

namespace App\Services\Center;

use App\Constants\CenterClassStudentAssignmentConstants;
use App\Repository\Center\CenterClassEnrollmentRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Throwable;

class CenterClassStudentImportService
{
    public function __construct(
        private readonly CenterClassEnrollmentRepository $enrollmentRepository
    ) {
    }

    /**
     * Preview existing students from an import file.
     *
     * @param UploadedFile $file
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function preview(UploadedFile $file): array
    {
        $rows = $this->readRows($file);
        $headerIndex = $this->findHeaderIndex($rows);

        if (null === $headerIndex) {
            throw ValidationException::withMessages([
                'student_file' => 'File import không có cột Mã học viên hợp lệ.',
            ]);
        }

        $studentColumn = $this->findStudentColumn($rows[$headerIndex]);
        $parsedRows = $this->parseStudentRows($rows, $headerIndex, $studentColumn);
        $studentIds = array_values(array_unique(array_column($parsedRows, 'student_id')));
        $students = $this->enrollmentRepository->getStudentsByIds($studentIds);
        $studentsById = $students->keyBy('masv');
        $seen = [];
        $validStudents = [];
        $duplicates = [];
        $errors = [];

        foreach ($parsedRows as $row) {
            $studentId = $row['student_id'];

            if (isset($seen[$studentId])) {
                $duplicates[] = [
                    'row' => $row['row'],
                    'student_id' => $studentId,
                    'first_row' => $seen[$studentId],
                ];
                continue;
            }

            $seen[$studentId] = $row['row'];
            $student = $studentsById->get($studentId);

            if ('' === $studentId) {
                $errors[] = [
                    'row' => $row['row'],
                    'student_id' => '',
                    'message' => 'Mã học viên không được để trống.',
                ];
                continue;
            }

            if (!$student) {
                $errors[] = [
                    'row' => $row['row'],
                    'student_id' => $studentId,
                    'message' => 'Mã học viên không tồn tại trong hệ thống.',
                ];
                continue;
            }

            $validStudents[] = [
                'masv' => $student->masv,
                'hodem' => $student->hodem,
                'ten' => $student->ten,
                'email' => $student->email,
            ];
        }

        return [
            'students' => $validStudents,
            'duplicates' => $duplicates,
            'errors' => $errors,
            'valid_count' => count($validStudents),
            'has_errors' => !empty($errors),
        ];
    }

    /**
     * Read spreadsheet rows.
     *
     * @param UploadedFile $file
     *
     * @throws ValidationException
     *
     * @return array
     */
    private function readRows(UploadedFile $file): array
    {
        try {
            $path = $file->getRealPath();
            $reader = IOFactory::createReaderForFile($path);
            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($path);
        } catch (Throwable) {
            throw ValidationException::withMessages([
                'student_file' => 'Không thể đọc file import học viên.',
            ]);
        }

        $sheet = $spreadsheet->getActiveSheet();
        $maximumRows = CenterClassStudentAssignmentConstants::IMPORT_MAX_ROWS
            + CenterClassStudentAssignmentConstants::IMPORT_HEADER_SCAN_ROWS;

        if ($sheet->getHighestDataRow() > $maximumRows) {
            $spreadsheet->disconnectWorksheets();

            throw ValidationException::withMessages([
                'student_file' => 'File import vượt quá số dòng cho phép.',
            ]);
        }

        $rows = $sheet->toArray('', true, false, false);
        $spreadsheet->disconnectWorksheets();

        return $rows;
    }

    /**
     * Find the header row.
     *
     * @param array $rows
     *
     * @return int|null
     */
    private function findHeaderIndex(array $rows): ?int
    {
        foreach (array_slice(
            $rows,
            0,
            CenterClassStudentAssignmentConstants::IMPORT_HEADER_SCAN_ROWS,
            true
        ) as $index => $row) {
            if (null !== $this->findStudentColumn((array)$row)) {
                return (int)$index;
            }
        }

        return null;
    }

    /**
     * Find the student identifier column.
     *
     * @param array $row
     *
     * @return int|null
     */
    private function findStudentColumn(array $row): ?int
    {
        foreach ($row as $index => $heading) {
            $normalized = $this->normalizeHeading((string)$heading);

            if (in_array($normalized, CenterClassStudentAssignmentConstants::IMPORT_HEADER_ALIASES, true)) {
                return (int)$index;
            }
        }

        return null;
    }

    /**
     * Parse student identifiers from spreadsheet rows.
     *
     * @param array $rows
     * @param int $headerIndex
     * @param int $studentColumn
     *
     * @throws ValidationException
     *
     * @return array
     */
    private function parseStudentRows(array $rows, int $headerIndex, int $studentColumn): array
    {
        $parsedRows = [];

        foreach (array_slice($rows, $headerIndex + 1, null, true) as $index => $row) {
            $values = (array)$row;
            $studentId = trim((string)($values[$studentColumn] ?? ''));

            if ('' === $studentId && empty(array_filter($values, fn (mixed $value): bool => '' !== trim((string)$value)))) {
                continue;
            }

            if ('' === $studentId) {
                $parsedRows[] = [
                    'row' => (int)$index + 1,
                    'student_id' => '',
                ];
                continue;
            }

            $parsedRows[] = [
                'row' => (int)$index + 1,
                'student_id' => $studentId,
            ];
        }

        if (count($parsedRows) > CenterClassStudentAssignmentConstants::IMPORT_MAX_ROWS) {
            throw ValidationException::withMessages([
                'student_file' => 'File import vượt quá số dòng cho phép.',
            ]);
        }

        if (empty($parsedRows)) {
            throw ValidationException::withMessages([
                'student_file' => 'File import không có dữ liệu học viên.',
            ]);
        }

        return $parsedRows;
    }

    /**
     * Normalize an import heading.
     *
     * @param string $heading
     *
     * @return string
     */
    private function normalizeHeading(string $heading): string
    {
        $heading = preg_replace('/^\xEF\xBB\xBF/', '', $heading) ?? $heading;

        return preg_replace('/\s+/', ' ', mb_strtolower(trim(Str::ascii($heading)))) ?? '';
    }
}
