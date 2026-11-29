<?php

namespace App\Handler\Center;

use App\Repository\Center\CompanyInfoRepository;
use App\Validators\Request\CompanyInfoValidator;
use Exception;
use RuntimeException;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CompanyInfoHandler
{
    public function __construct(
        private readonly CompanyInfoRepository $repository,
        private readonly CompanyInfoValidator $validator
    ) {
    }

    /**
     * Get company info data for admin edit view.
     *
     * @return array
     */
    public function getEditData(): array
    {
        return [
            'company' => $this->repository->getCompanyInfo(),
        ];
    }

    /**
     * Process updating company info.
     *
     * @param Request $request
     *
     * @throws Exception
     *
     * @return void
     */
    public function updateCompanyInfo(Request $request): void
    {
        $validated = $this->validator->validateUpdate($request);

        $currentInfo = $this->repository->getCompanyInfo();
        $avatarUrl = $currentInfo['avatar'] ?? '';

        if ($request->hasFile('avatar')) {
            $avatarFile = $request->file('avatar');
            if ($avatarFile instanceof UploadedFile && $avatarFile->isValid()) {
                $avatarUrl = $this->uploadAvatar($avatarFile);
            }
        }

        $saveData = [
            'avatar' => $avatarUrl,
            'name' => trim($validated['name']),
            'phone' => isset($validated['phone']) ? trim($validated['phone']) : '',
            'hotline' => isset($validated['hotline']) ? trim($validated['hotline']) : '',
            'email' => isset($validated['email']) ? trim($validated['email']) : '',
            'address' => isset($validated['address']) ? trim($validated['address']) : '',
            'introduction' => isset($validated['introduction']) ? trim($validated['introduction']) : '',
        ];

        $this->repository->saveCompanyInfo($saveData);
    }

    /**
     * Upload company avatar file to storage.
     *
     * @param UploadedFile $file
     *
     * @return string
     */
    private function uploadAvatar(UploadedFile $file): string
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $filename = 'company_logo_' . time() . '_' . Str::random(6) . '.' . $extension;
        $path = 'company/' . $filename;
        $r2Url = config('filesystems.disks.r2.url') ?: env('CLOUDFLARE_R2_URL');

        $contents = file_get_contents($file->getRealPath());

        if (false === $contents) {
            throw new RuntimeException('Failed to read uploaded company logo file content.');
        }

        if (!$r2Url) {
            $saved = Storage::disk('public')->put($path, $contents);

            if (!$saved) {
                throw new RuntimeException('Failed to upload company logo locally.');
            }

            return asset('storage/' . $path);
        }

        $saved = Storage::disk('r2')->put($path, $contents, 'public');

        if (!$saved) {
            throw new RuntimeException('Failed to upload company logo to R2.');
        }

        return rtrim($r2Url, '/') . '/' . $path;
    }
}
