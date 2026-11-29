<?php

namespace Tests\Unit\Center;

use App\Entity\Center\CenterExam;
use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler;
use App\Handler\Center\KiemTraCuoiHocPhan\RandomExamHandler;
use App\Repository\Center\ExamRepository;
use App\Services\Center\CenterExamOutcomeService;
use App\Services\Center\CenterExamSiteService;
use App\Services\Center\CenterLeadSyncService;
use Mockery;
use Tests\TestCase;

class ExamUpdateRedirectTest extends TestCase
{
    /**
     * Keep an already published exam on its edit page after an update.
     *
     * @return void
     */
    public function testUpdatingPublishedExamDoesNotAnnouncePublicationAgain(): void
    {
        $result = $this->updateResult(CenterExam::STATUS_PUBLISHED);

        $this->assertSame('/admincp/center/thi/17', $result['redirect_url']);
        $this->assertSame('Cập nhật thông tin thành công.', $result['flash_message']);
    }

    /**
     * Keep a newly published exam on its edit page with the publication notice.
     *
     * @return void
     */
    public function testPublishingDraftExamStaysOnEditPage(): void
    {
        $result = $this->updateResult(CenterExam::STATUS_DRAFT);

        $this->assertSame('/admincp/center/thi/17', $result['redirect_url']);
        $this->assertSame('Đã công khai & phát hành đề thi thành công.', $result['flash_message']);
    }

    /**
     * Run an exam update with one stored status.
     *
     * @param string $previousStatus
     *
     * @return array
     */
    private function updateResult(string $previousStatus): array
    {
        $repository = Mockery::mock(ExamRepository::class);
        $repository->shouldReceive('find')->once()->with(17, ['status'])->andReturn((object)['status' => $previousStatus]);

        $handler = Mockery::mock(KiemTraCuoiHocPhanHandler::class, [
            Mockery::mock(RandomExamHandler::class),
            Mockery::mock(CenterLeadSyncService::class),
            $repository,
            Mockery::mock(CenterExamOutcomeService::class),
            Mockery::mock(CenterExamSiteService::class),
        ])->makePartial();
        $handler->shouldReceive('getQuestionStructureBlockingMessage')->once()->with(17, [])->andReturn(null);
        $handler->shouldReceive('update')->once()->with(17, [])->andReturn(true);

        return $handler->handleExamUpdate(17, [], CenterExam::STATUS_PUBLISHED);
    }
}
