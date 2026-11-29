<?php

namespace Tests\Unit\Center;

use App\Repository\Center\GvCenterDashboardRepository;
use App\Services\Center\TeacherProgramPreviewAccessService;
use Mockery;
use Tests\TestCase;

class TeacherProgramPreviewAccessServiceTest extends TestCase
{
    /**
     * Reject a document whose name matches a program file in another folder.
     *
     * @return void
     */
    public function testDocumentWithMatchingBasenameFromAnotherFolderIsDenied(): void
    {
        $repository = Mockery::mock(GvCenterDashboardRepository::class);
        $repository->shouldReceive('teacherHasProgram')->once()->with('teacher@example.com', 7)->andReturn(true);
        $repository->shouldReceive('getTeacherProgramDocuments')->once()->with([9])->andReturn(collect([
            9 => (object)[
                'file_name' => 'lesson.pdf',
                'file_path' => 'center_monhoc/other/lesson.pdf',
            ],
        ]));
        $repository->shouldReceive('getTeacherProgramSubjects')->once()->with(7)->andReturn(collect([
            (object)[
                'giao_trinh_files' => 'center_monhoc/course/lesson.pdf',
                'sessions_json' => '[]',
            ],
        ]));

        $service = new TeacherProgramPreviewAccessService($repository);

        $this->assertFalse($service->canPreview('teacher@example.com', 7, 'document', 9));
    }

    /**
     * Allow a document whose stored path matches the program material.
     *
     * @return void
     */
    public function testDocumentWithMatchingProgramPathIsAllowed(): void
    {
        $repository = Mockery::mock(GvCenterDashboardRepository::class);
        $repository->shouldReceive('teacherHasProgram')->once()->with('teacher@example.com', 7)->andReturn(true);
        $repository->shouldReceive('getTeacherProgramDocuments')->once()->with([9])->andReturn(collect([
            9 => (object)[
                'file_name' => 'lesson.pdf',
                'file_path' => 'center_monhoc/course/lesson.pdf',
            ],
        ]));
        $repository->shouldReceive('getTeacherProgramSubjects')->once()->with(7)->andReturn(collect([
            (object)[
                'giao_trinh_files' => 'center_monhoc/course/lesson.pdf',
                'sessions_json' => '[]',
            ],
        ]));

        $service = new TeacherProgramPreviewAccessService($repository);

        $this->assertTrue($service->canPreview('teacher@example.com', 7, 'document', 9));
    }
}
