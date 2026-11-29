<?php

namespace Tests\Unit\Center;

use App\Validators\Request\TaiLieuValidator;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class CurriculumMaterialUploadLimitTest extends TestCase
{
    /**
     * Keep large ZIP uploads away from the PHP upload endpoint.
     *
     * @return void
     */
    public function test_curriculum_zip_over_fifty_megabytes_requires_direct_upload(): void
    {
        $file = UploadedFile::fake()->create('curriculum.zip', 51 * 1024, 'application/zip');

        $this->expectException(ValidationException::class);

        (new TaiLieuValidator())->validateUpload([
            'upload_context' => 'curriculum_material',
            'ten' => 'Curriculum',
            'file' => $file,
        ]);
    }

    /**
     * Keep the standard document limit for non-ZIP materials.
     *
     * @return void
     */
    public function test_curriculum_pdf_still_has_fifty_megabyte_limit(): void
    {
        $file = UploadedFile::fake()->create('lesson.pdf', 51 * 1024, 'application/pdf');

        $this->expectException(ValidationException::class);

        (new TaiLieuValidator())->validateUpload([
            'upload_context' => 'curriculum_material',
            'ten' => 'Lesson',
            'file' => $file,
        ]);
    }

}
