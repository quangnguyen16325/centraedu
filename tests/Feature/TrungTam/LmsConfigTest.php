<?php

namespace Tests\Feature\TrungTam;

use App\Repository\Center\AdminLmsConfigRepository;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LmsConfigTest extends TestCase
{
    /**
     * Test LMS Hub stats structure and non-null array return.
     */
    public function test_lms_hub_stats_returns_valid_array()
    {
        $repo = app(AdminLmsConfigRepository::class);
        $stats = $repo->getLmsHubStats();

        $this->assertIsArray($stats);
        $this->assertArrayHasKey('baigiang', $stats);
        $this->assertArrayHasKey('tailieu', $stats);
        $this->assertArrayHasKey('quiz', $stats);
        $this->assertArrayHasKey('question_bank', $stats);
        $this->assertArrayHasKey('active_learners', $stats);
        $this->assertArrayHasKey('avg_progress', $stats);
    }

    /**
     * Test creating LMS config with class linkage and notes.
     */
    public function test_create_lms_config_with_class_and_notes()
    {
        $repo = app(AdminLmsConfigRepository::class);

        $payload = [
            'ten_he_thong' => 'Moodle Test System ' . time(),
            'loai' => 'moodle',
            'center_lhp_id' => 1,
            'api_url' => 'https://moodle.vku.udn.vn/webservice/rest/server.php',
            'api_key' => 'test_token_key_123',
            'api_secret' => 'test_secret_456',
            'ghi_chu' => 'Ghi chú hệ thống thông tin học sinh',
            'is_active' => 1,
            'created_by' => 'admin@vku.udn.vn',
            'created_at' => now(),
            'updated_at' => now(),
        ];

        $id = $repo->createLmsConfig($payload);

        $this->assertGreaterThan(0, $id);

        $record = DB::table('table_center_lms_config')->where('id', $id)->first();
        $this->assertNotNull($record);
        $this->assertEquals($payload['ten_he_thong'], $record->ten_he_thong);
        $this->assertEquals(1, $record->center_lhp_id);
        $this->assertEquals('Ghi chú hệ thống thông tin học sinh', $record->ghi_chu);

        $repo->deleteLmsConfig($id);
    }
}
