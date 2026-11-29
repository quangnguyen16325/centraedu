<?php

namespace Tests\Unit\Center;

use App\Constants\CenterClassroomWorkspaceConstants;
use App\Repository\Center\CenterClassroomModerationRepository;
use App\Repository\Center\CenterClassroomWorkspaceRepository;
use App\Repository\Center\CenterClassroomWorkspaceStateRepository;
use App\Repository\Center\GvCenterRepository;
use App\Services\Center\CenterClassroomWorkspaceService;
use DOMDocument;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class GvCenterCurriculumMaterialsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        DB::purge('sqlite');

        Schema::create('table_center_lophocphan', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('program_id')->nullable();
            $table->text('programs_json')->nullable();
            $table->unsignedBigInteger('khoa_hoc_id')->nullable();
        });
        Schema::create('table_center_khoa_hoc', function (Blueprint $table): void {
            $table->id();
            $table->text('program_id')->nullable();
        });
        Schema::create('table_center_khoa_hoc_program', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('khoa_hoc_id');
            $table->unsignedBigInteger('program_id');
            $table->integer('thu_tu')->default(0);
        });
        Schema::create('table_center_monhoc', function (Blueprint $table): void {
            $table->id();
            $table->text('giao_trinh_files')->nullable();
            $table->text('sessions_json')->nullable();
        });
        Schema::create('table_center_program_hocphan', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('program_id');
            $table->unsignedBigInteger('id_hocphan');
            $table->text('giao_trinh_files')->nullable();
            $table->text('sessions_json')->nullable();
        });
        Schema::create('table_center_tailieu', function (Blueprint $table): void {
            $table->id();
            $table->string('ten');
            $table->string('file_name');
            $table->string('file_path');
            $table->string('loai')->nullable();
            $table->unsignedBigInteger('program_id')->nullable();
            $table->unsignedBigInteger('monhoc_id')->nullable();
            $table->boolean('is_public')->default(false);
            $table->timestamps();
        });
        Schema::create('table_center_online_session', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('center_lhp_id');
            $table->unsignedBigInteger('tai_lieu')->nullable();
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
        });
        Schema::create('table_center_online_session_materials', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('online_session_id');
            $table->string('source_type');
            $table->unsignedBigInteger('source_id');
            $table->string('display_name');
            $table->string('material_type');
            $table->string('assigned_by');
            $table->integer('sort_order');
            $table->timestamps();
        });
        Schema::create('table_center_online_session_presentations', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('online_session_id');
            $table->unsignedBigInteger('primary_material_id')->nullable();
            $table->unsignedBigInteger('active_material_id')->nullable();
            $table->integer('current_page')->default(1);
            $table->integer('sequence')->default(0);
            $table->timestamps();
        });

        DB::table('table_center_monhoc')->insert([['id' => 100], ['id' => 200], ['id' => 300]]);
        DB::table('table_center_program_hocphan')->insert([
            [
                'program_id' => 10,
                'id_hocphan' => 100,
                'giao_trinh_files' => '/storage/program-a.pdf',
                'sessions_json' => json_encode([['comps' => [['type' => 'doc', 'sourceId' => 1]]]]),
            ],
            [
                'program_id' => 20,
                'id_hocphan' => 200,
                'giao_trinh_files' => '/storage/program-b.pdf',
                'sessions_json' => json_encode([['items' => [['type' => 'document', 'source_id' => 2]]]]),
            ],
            [
                'program_id' => 30,
                'id_hocphan' => 300,
                'giao_trinh_files' => null,
                'sessions_json' => json_encode([['comps' => [['type' => 'doc', 'sourceId' => 3]]]]),
            ],
        ]);

        foreach ([
            [1, 'program-a-content.pdf', 10, 100],
            [2, 'program-b-content.pdf', 20, 200],
            [3, 'other-program.pdf', 30, 300],
            [4, 'unreferenced-program-a.pdf', 10, 100],
            [5, 'unreferenced-subject-a.pdf', null, 100],
            [6, 'program-a.pdf', 10, 100],
            [7, 'program-b.pdf', 20, 200],
        ] as [$id, $name, $programId, $subjectId]) {
            DB::table('table_center_tailieu')->insert([
                'id' => $id,
                'ten' => $name,
                'file_name' => $name,
                'file_path' => '/storage/' . $name,
                'program_id' => $programId,
                'monhoc_id' => $subjectId,
            ]);
        }

        DB::table('table_center_khoa_hoc')->insert(['id' => 70, 'program_id' => '[10,20]']);
        DB::table('table_center_lophocphan')->insert([
            'id' => 50,
            'program_id' => 10,
            'programs_json' => json_encode([['id' => 10], ['id' => 20]]),
            'khoa_hoc_id' => 70,
        ]);
        DB::table('table_center_online_session')->insert(['id' => 80, 'center_lhp_id' => 50]);
    }

    /**
     * Show only referenced materials from both programs of the class.
     *
     * @return void
     */
    public function testClassWithTwoProgramsShowsOnlyTheirCurriculumMaterials(): void
    {
        $materials = (new GvCenterRepository())->getCurriculumMaterialsForSession((object)[
            'id' => 80,
            'class_id' => 50,
            'program_id' => 10,
            'programs_json' => json_encode([['id' => 10], ['id' => 20]]),
        ]);

        $this->assertSame([1, 6, 2, 7], $materials->pluck('id')->all());
        $this->assertSame(7, DB::table('table_center_tailieu')->count());
    }

    /**
     * Show the same two-program catalog in the admin session material picker.
     *
     * @return void
     */
    public function testAdminMaterialPickerUsesClassCurriculum(): void
    {
        $session = (object)[
            'id' => 80,
            'center_lhp_id' => 50,
            'meeting_platform' => 'zoom',
            'program_id' => 10,
        ];
        $workspaceRepository = $this->createMock(CenterClassroomWorkspaceRepository::class);
        $workspaceRepository->method('findSessionContext')->with(80)->willReturn($session);
        $workspaceRepository->method('getAvailableSources')->with($session)->willReturn(['homeworks' => collect()]);
        $service = new CenterClassroomWorkspaceService(
            $workspaceRepository,
            $this->createMock(CenterClassroomWorkspaceStateRepository::class),
            $this->createMock(CenterClassroomModerationRepository::class),
            new GvCenterRepository(),
            new DOMDocument()
        );

        $sources = $service->getAvailableSources(80, [
            'role' => CenterClassroomWorkspaceConstants::ROLE_ADMIN,
            'key' => 'admin@example.test',
        ]);

        $this->assertSame([1, 6, 2, 7], $sources['documents']->pluck('id')->all());
        $this->assertSame([], $sources['homeworks']->all());
    }

    /**
     * Reject a document that is absent from both class programs.
     *
     * @return void
     */
    public function testAdminCannotAttachUnrelatedProgramDocument(): void
    {
        $session = (object)[
            'id' => 80,
            'center_lhp_id' => 50,
            'meeting_platform' => 'zoom',
            'program_id' => 10,
        ];
        $workspaceRepository = $this->createMock(CenterClassroomWorkspaceRepository::class);
        $workspaceRepository->method('findSessionContext')->with(80)->willReturn($session);
        $workspaceRepository->expects($this->once())
            ->method('findAvailableSource')
            ->with($session, CenterClassroomWorkspaceConstants::SOURCE_DOCUMENT, 3, [1, 6, 2, 7])
            ->willReturn(null);
        $service = new CenterClassroomWorkspaceService(
            $workspaceRepository,
            $this->createMock(CenterClassroomWorkspaceStateRepository::class),
            $this->createMock(CenterClassroomModerationRepository::class),
            new GvCenterRepository(),
            new DOMDocument()
        );

        $this->expectException(AuthorizationException::class);

        $service->attachMaterial(80, CenterClassroomWorkspaceConstants::SOURCE_DOCUMENT, 3, false, [
            'role' => CenterClassroomWorkspaceConstants::ROLE_ADMIN,
            'key' => 'admin@example.test',
        ]);
    }

    /**
     * Permit a document from the class's second program.
     *
     * @return void
     */
    public function testAdminCanFindSecondProgramDocumentForAttachment(): void
    {
        $source = (new CenterClassroomWorkspaceRepository())->findAvailableSource(
            (object)['program_id' => 10],
            CenterClassroomWorkspaceConstants::SOURCE_DOCUMENT,
            2,
            [1, 6, 2, 7]
        );

        $this->assertSame(2, (int)$source->id);
    }

    /**
     * Resolve both programs from the course when the class has no override.
     *
     * @return void
     */
    public function testCourseProgramListIsUsedWhenClassHasNoOverride(): void
    {
        DB::table('table_center_lophocphan')->where('id', 50)->update(['programs_json' => null]);

        $materials = (new GvCenterRepository())->getCurriculumMaterialsForSession((object)[
            'id' => 80,
            'class_id' => 50,
        ]);

        $this->assertSame([1, 6, 2, 7], $materials->pluck('id')->all());
    }

    /**
     * Use both programs from the course pivot when no class override exists.
     *
     * @return void
     */
    public function testCoursePivotIncludesBothPrograms(): void
    {
        DB::table('table_center_lophocphan')->where('id', 50)->update(['programs_json' => null]);
        DB::table('table_center_khoa_hoc')->where('id', 70)->update(['program_id' => '10']);
        DB::table('table_center_khoa_hoc_program')->insert([
            ['khoa_hoc_id' => 70, 'program_id' => 10, 'thu_tu' => 0],
            ['khoa_hoc_id' => 70, 'program_id' => 20, 'thu_tu' => 1],
        ]);

        $materials = (new GvCenterRepository())->getCurriculumMaterialsForSession((object)[
            'id' => 80,
            'class_id' => 50,
        ]);

        $this->assertSame([1, 6, 2, 7], $materials->pluck('id')->all());
    }

    /**
     * Keep a class override limited to its own program list.
     *
     * @return void
     */
    public function testClassOverrideDoesNotInheritExtraCoursePrograms(): void
    {
        DB::table('table_center_lophocphan')->where('id', 50)->update([
            'programs_json' => json_encode([['id' => 10]]),
        ]);

        $materials = (new GvCenterRepository())->getCurriculumMaterialsForSession((object)[
            'id' => 80,
            'class_id' => 50,
        ]);

        $this->assertSame([1, 6], $materials->pluck('id')->all());
    }

    /**
     * Include a document added to program content by URL.
     *
     * @return void
     */
    public function testProgramContentUrlBecomesSelectable(): void
    {
        DB::table('table_center_program_hocphan')
            ->where('program_id', 20)
            ->update(['sessions_json' => json_encode([['comps' => [
                ['type' => 'doc', 'sourceId' => 2],
                ['type' => 'doc', 'name' => 'Tài liệu bổ sung', 'url' => '/storage/extra.pdf'],
            ]]])]);

        $materials = (new GvCenterRepository())->getCurriculumMaterialsForSession((object)[
            'id' => 80,
            'class_id' => 50,
        ]);

        $this->assertContains('extra.pdf', $materials->pluck('file_name')->all());
        $this->assertSame(20, (int)DB::table('table_center_tailieu')->where('file_path', '/storage/extra.pdf')->value('program_id'));
    }

    /**
     * Reuse the program catalog across sessions without sharing selection state.
     *
     * @return void
     */
    public function testCatalogIsLoadedOnceForSessionsOfTheSameClass(): void
    {
        $repository = new GvCenterRepository();
        $first = $repository->getCurriculumMaterialsForSession((object)[
            'id' => 80,
            'class_id' => 50,
            'tai_lieu' => 1,
        ]);

        DB::connection()->enableQueryLog();
        DB::connection()->flushQueryLog();

        $second = $repository->getCurriculumMaterialsForSession((object)[
            'id' => 81,
            'class_id' => 50,
            'tai_lieu' => 2,
        ]);

        $this->assertCount(1, DB::connection()->getQueryLog());
        $this->assertSame(1, $first->firstWhere('is_selected', true)->id);
        $this->assertSame(2, $second->firstWhere('is_selected', true)->id);
        DB::connection()->disableQueryLog();
    }

    /**
     * Reject an unrelated document when saving the session selection.
     *
     * @return void
     */
    public function testSelectionRejectsDocumentsOutsideThePrograms(): void
    {
        $repository = new GvCenterRepository();

        $this->assertFalse($repository->setSessionPresentationMaterial(80, 3, 'teacher@example.test'));
        $this->assertFalse($repository->setSessionPresentationMaterial(80, 4, 'teacher@example.test'));
        $this->assertTrue($repository->setSessionPresentationMaterial(80, 2, 'teacher@example.test'));
        $this->assertSame(2, (int)DB::table('table_center_online_session')->where('id', 80)->value('tai_lieu'));
        $this->assertSame(2, $repository->getCurrentSessionMaterialId(80));
    }
}
