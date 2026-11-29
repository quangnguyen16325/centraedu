<?php

namespace Tests\Unit\Center;

use App\Constants\BbbConstants;
use App\Constants\CenterLearningModeConstants;
use App\Handler\Center\BbbPrejoinHandler;
use App\Services\Center\CenterClassLearningConfigService;
use Illuminate\Http\Request;
use ReflectionMethod;
use Tests\TestCase;

class BbbRecordingPermissionTest extends TestCase
{
    /**
     * Store the teacher stop-recording option in the online config.
     *
     * @return void
     */
    public function testOnlineConfigStoresOption(): void
    {
        $this->assertTrue($this->buildOnlineConfig(['tt_gv_dung_ghi_hinh' => '1'])[BbbConstants::CONFIG_TEACHER_CAN_STOP_RECORDING]);
        $this->assertFalse($this->buildOnlineConfig(['tt_gv_dung_ghi_hinh' => '0'])[BbbConstants::CONFIG_TEACHER_CAN_STOP_RECORDING]);
        $this->assertFalse($this->buildOnlineConfig([])[BbbConstants::CONFIG_TEACHER_CAN_STOP_RECORDING]);
    }

    /**
     * Block stopping the recording unless the class allows it.
     *
     * @return void
     */
    public function testTeacherCanStopRecordingOnlyWhenConfigured(): void
    {
        $this->assertFalse($this->teacherCanStop(null));
        $this->assertFalse($this->teacherCanStop(json_encode(['gv_vao_truoc' => 15])));
        $this->assertFalse($this->teacherCanStop(json_encode([BbbConstants::CONFIG_TEACHER_CAN_STOP_RECORDING => false])));
        $this->assertTrue($this->teacherCanStop(json_encode([BbbConstants::CONFIG_TEACHER_CAN_STOP_RECORDING => true])));
    }

    /**
     * Build the online config from request input.
     *
     * @param array $input
     *
     * @return array
     */
    private function buildOnlineConfig(array $input): array
    {
        $request = Request::create('/', 'POST', array_merge([
            'loai_hinh_hoc' => [CenterLearningModeConstants::ONLINE_MODE],
        ], $input));
        $config = $this->app->make(CenterClassLearningConfigService::class)->buildFromRequest($request);

        return json_decode((string)$config['cau_hinh_truc_tuyen'], true);
    }

    /**
     * Call the private recording permission check.
     *
     * @param string|null $onlineConfig
     *
     * @return bool
     */
    private function teacherCanStop(?string $onlineConfig): bool
    {
        $handler = $this->app->make(BbbPrejoinHandler::class);
        $method = new ReflectionMethod($handler, 'teacherCanStopRecording');

        return $method->invoke($handler, (object)['cau_hinh_truc_tuyen' => $onlineConfig]);
    }
}
