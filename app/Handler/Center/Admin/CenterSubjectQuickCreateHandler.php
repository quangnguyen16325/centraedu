<?php

namespace App\Handler\Center\Admin;

use App\Constants\CenterSubjectConstants;
use App\Repository\Center\CenterSubjectRepository;
use App\Validators\Request\CenterSubjectQuickCreateValidator;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class CenterSubjectQuickCreateHandler
{
    public function __construct(
        private readonly CenterSubjectRepository $repository,
        private readonly CenterSubjectQuickCreateValidator $validator
    ) {
    }

    /**
     * Create a subject from the program setup workflow.
     *
     * @param Request $request
     *
     * @throws RuntimeException|ValidationException
     *
     * @return array
     */
    public function create(Request $request): array
    {
        if (!$this->isCenterAdministrator($request)) {
            return $this->response(['error' => CenterSubjectConstants::MESSAGE_UNAUTHORIZED], 401);
        }

        $data = $this->validator->validate($request);
        $subjectCode = trim((string)($data['ma_monhoc'] ?? ''));

        if ('' !== $subjectCode) {
            return $this->createWithCode($data, $subjectCode);
        }

        return $this->createWithGeneratedCode($data);
    }

    /**
     * Create a subject with an explicitly supplied code.
     *
     * @param array $data
     * @param string $subjectCode
     *
     * @throws RuntimeException
     *
     * @return array
     */
    private function createWithCode(array $data, string $subjectCode): array
    {
        if ($this->repository->subjectCodeExists($subjectCode)) {
            return $this->duplicateCodeResponse();
        }

        return $this->persistSubject($data, $subjectCode);
    }

    /**
     * Create a subject with a generated unique code.
     *
     * @param array $data
     *
     * @throws RuntimeException
     *
     * @return array
     */
    private function createWithGeneratedCode(array $data): array
    {
        for ($attempt = 0; $attempt < CenterSubjectConstants::AUTO_CODE_MAX_ATTEMPTS; $attempt++) {
            $response = $this->persistSubject($data, $this->generateSubjectCode());

            if (201 === $response['status']) {
                return $response;
            }
        }

        return $this->response(['error' => CenterSubjectConstants::MESSAGE_AUTO_CODE_FAILED], 422);
    }

    /**
     * Persist a subject and build the quick-create response.
     *
     * @param array $data
     * @param string $subjectCode
     *
     * @throws RuntimeException
     *
     * @return array
     */
    private function persistSubject(array $data, string $subjectCode): array
    {
        try {
            $subjectId = $this->repository->create([
                'ma_monhoc' => $subjectCode,
                'ten_monhoc' => trim((string)$data['ten_monhoc']),
                'so_tin_chi' => (int)($data['so_tin_chi'] ?? CenterSubjectConstants::DEFAULT_CREDITS),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (UniqueConstraintViolationException) {
            return $this->duplicateCodeResponse();
        } catch (QueryException $exception) {
            if ($this->isDuplicateCodeException($exception)) {
                return $this->duplicateCodeResponse();
            }

            throw new RuntimeException('Unable to create the subject.', 0, $exception);
        }

        $subject = $this->repository->findQuickCreateSubject($subjectId);

        if (null === $subject) {
            throw new RuntimeException('Created subject could not be loaded.');
        }

        return $this->response([
            'success' => true,
            'id' => $subject->id,
            'code' => $subject->ma_monhoc,
            'name' => $subject->ten_monhoc,
            'label' => $subject->ma_monhoc . ' - ' . $subject->ten_monhoc,
        ], 201);
    }

    /**
     * Build a generated subject code.
     *
     * @return string
     */
    private function generateSubjectCode(): string
    {
        return CenterSubjectConstants::CODE_PREFIX
            . Str::upper(Str::random(CenterSubjectConstants::AUTO_CODE_LENGTH));
    }

    /**
     * Check whether a database error is a duplicate subject-code error.
     *
     * @param QueryException $exception
     *
     * @return bool
     */
    private function isDuplicateCodeException(QueryException $exception): bool
    {
        $sqlState = (string)($exception->errorInfo[0] ?? $exception->getCode());

        if (!in_array($sqlState, ['23000', '23505'], true)) {
            return false;
        }

        $message = Str::lower($exception->getMessage());

        return str_contains($message, 'ma_monhoc')
            || str_contains($message, 'table_center_monhoc')
            || str_contains($message, 'duplicate');
    }

    /**
     * Check whether the request belongs to a center administrator.
     *
     * @param Request $request
     *
     * @return bool
     */
    private function isCenterAdministrator(Request $request): bool
    {
        return $request->session()->has('emailtrungtam');
    }

    /**
     * Build a duplicate-code response.
     *
     * @return array
     */
    private function duplicateCodeResponse(): array
    {
        return $this->response(['error' => CenterSubjectConstants::MESSAGE_CODE_EXISTS], 422);
    }

    /**
     * Build a JSON response payload.
     *
     * @param array $payload
     * @param int $status
     *
     * @return array
     */
    private function response(array $payload, int $status): array
    {
        return [
            'payload' => $payload,
            'status' => $status,
        ];
    }
}
