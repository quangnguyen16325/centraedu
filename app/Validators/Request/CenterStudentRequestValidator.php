<?php

namespace App\Validators\Request;

use App\Validators\CenterStudentValidator;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CenterStudentRequestValidator
{
    /**
     * Create a center student request validator instance.
     *
     * @param CenterStudentValidator $studentValidator
     *
     * @return void
     */
    public function __construct(
        private readonly CenterStudentValidator $studentValidator
    ) {
    }

    /**
     * Validate and normalize student list filters.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateIndexFilters(Request $request): array
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'lhp_id' => ['nullable', 'integer', 'min:1'],
            'program_id' => ['nullable', 'integer', 'min:1'],
            'course_id' => ['nullable', 'integer', 'min:1'],
            'class_status' => ['nullable', 'in:assigned,unassigned'],
            'account_status' => ['nullable', 'in:active,inactive'],
            'score_sort' => ['nullable', 'in:name_asc,name_desc,score_desc,score_asc'],
        ]);

        $search = preg_replace('/\s+/u', ' ', trim((string)($validated['search'] ?? '')));
        $validated['search'] = '' !== $search ? $search : null;

        return $validated;
    }

    /**
     * Validate student create request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateCreate(Request $request): array
    {
        return $this->studentValidator->validateCreate($request);
    }

    /**
     * Validate class setup student browser filters.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateClassSetupBrowser(Request $request): array
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'scope' => ['nullable', 'in:all,unassigned'],
            'period' => ['nullable', 'in:all,today,7,30'],
            'offset' => ['nullable', 'integer', 'min:0', 'max:5000'],
            'limit' => ['nullable', 'integer', 'min:10', 'max:50'],
            'exclude_ids' => ['nullable', 'array', 'max:100'],
            'exclude_ids.*' => ['string', 'max:100', 'distinct'],
        ]);
        $query = preg_replace('/\s+/u', ' ', trim((string)($validated['q'] ?? '')));

        return [
            'q' => '' !== $query ? $query : null,
            'scope' => $validated['scope'] ?? 'all',
            'period' => $validated['period'] ?? 'all',
            'offset' => (int)($validated['offset'] ?? 0),
            'limit' => (int)($validated['limit'] ?? 20),
            'exclude_ids' => array_values(array_filter(array_map(
                static fn (mixed $studentId): string => trim((string)$studentId),
                $validated['exclude_ids'] ?? []
            ))),
        ];
    }

    /**
     * Validate student update request.
     *
     * @param Request $request
     * @param string $currentMasv
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateUpdate(Request $request, string $currentMasv): array
    {
        return $this->studentValidator->validateUpdate($request, $currentMasv);
    }

    /**
     * Validate self profile update request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateSelfProfileUpdate(Request $request): array
    {
        return $this->studentValidator->validateSelfProfileUpdate($request);
    }

    /**
     * Validate bulk import request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateImport(Request $request): array
    {
        if ($request->has('students') && is_array($request->input('students'))) {
            return $request->validate([
                'center_lhp_id' => 'required|integer',
                'students' => 'required|array|min:1',
            ]);
        }

        $validated = $request->validate([
            'file' => 'required|file',
            'center_lhp_id' => 'required|integer',
        ]);

        $extension = strtolower($request->file('file')->getClientOriginalExtension());

        if (!in_array($extension, ['xlsx', 'xls', 'csv'], true)) {
            throw ValidationException::withMessages([
                'file' => 'Tệp import phải có định dạng xlsx, xls hoặc csv.',
            ]);
        }

        return $validated;
    }

    /**
     * Validate import duplicate check request.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateImportDuplicateCheck(Request $request): array
    {
        return $request->validate([
            'masvs' => ['nullable', 'array', 'max:5000'],
            'masvs.*' => ['string', 'max:50'],
            'emails' => ['nullable', 'array', 'max:5000'],
            'emails.*' => ['string', 'max:255'],
            'phones' => ['nullable', 'array', 'max:5000'],
            'phones.*' => ['string', 'max:50'],
        ]);
    }

    /**
     * Validate mark progress request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateMarkProgress(Request $request): array
    {
        return $request->validate([
            'masv' => 'required|string',
            'content_type' => 'required|string',
            'item_id' => 'required|integer',
        ]);
    }

    /**
     * Validate courses selected for a student.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateCourseRegistration(Request $request): array
    {
        return $request->validate([
            'course_ids' => ['required', 'array', 'min:1'],
            'course_ids.*' => ['required', 'integer', 'distinct', 'exists:table_center_khoa_hoc,id'],
        ], [
            'course_ids.required' => 'Vui lòng chọn ít nhất một khóa học.',
            'course_ids.min' => 'Vui lòng chọn ít nhất một khóa học.',
            'course_ids.*.exists' => 'Khóa học đã chọn không tồn tại.',
            'course_ids.*.distinct' => 'Danh sách khóa học không được trùng lặp.',
        ]);
    }
}
