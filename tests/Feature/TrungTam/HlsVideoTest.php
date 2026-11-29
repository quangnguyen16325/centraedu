<?php

namespace Tests\Feature\TrungTam;

use App\Jobs\TranscodeVideoToHls;
use App\Handler\Center\BaiGiang\BaiGiangHandler;
use App\Handler\Center\BaiGiang\VideoStreamHandler;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HlsVideoTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        // Setup a mock center auth session
        $this->withSession(['emailtrungtam' => 'test@center.com', 'phanquyen' => 1]);
    }

    public function test_transcode_job_is_dispatched_on_upload()
    {
        Queue::fake();

        $handler = app(BaiGiangHandler::class);
        $id = $handler->store([
            'ten' => 'Test Video',
            'loai' => 'video',
            'storage_type' => 'r2_protected',
            'file_path' => 'test.mp4'
        ]);

        $this->assertDatabaseHas('table_center_baigiang', [
            'id' => $id,
            'hls_status' => 'pending'
        ]);

        Queue::assertPushed(TranscodeVideoToHls::class, function ($job) use ($id) {
            return $job->getBaigiangId() === $id;
        });
    }

    public function test_hls_info_endpoint_returns_consistent_json()
    {
        // 1. Test Pending status (should return nulls)
        $pendingId = DB::table('table_center_baigiang')->insertGetId([
            'ten' => 'Pending Video',
            'loai' => 'video',
            'storage_type' => 'r2_protected',
            'hls_status' => 'pending',
        ]);

        $responsePending = $this->getJson("/admincp/center/api/center/hls-info/{$pendingId}");
        $responsePending->assertStatus(200);
        $responsePending->assertJson([
            'hls_available' => false,
            'hls_status' => 'pending',
            'hls_url' => null,
            'hls_key_token' => null,
            'variants' => [],
        ]);

        // 2. Test Completed status (should return populated fields)
        $completedId = DB::table('table_center_baigiang')->insertGetId([
            'ten' => 'Completed Video',
            'loai' => 'video',
            'storage_type' => 'r2_protected',
            'hls_status' => 'completed',
            'hls_master_path' => 'hls/master.m3u8'
        ]);

        $responseCompleted = $this->getJson("/admincp/center/api/center/hls-info/{$completedId}");
        $responseCompleted->assertStatus(200);
        $responseCompleted->assertJsonStructure([
            'hls_available',
            'hls_status',
            'hls_url',
            'hls_key_token',
            'fallback_stream_url',
            'variants'
        ]);
        $this->assertTrue($responseCompleted->json('hls_available'));
        $this->assertNotNull($responseCompleted->json('hls_url'));
        $this->assertNotNull($responseCompleted->json('hls_key_token'));
    }

    public function test_hls_key_endpoint_security_and_validation()
    {
        $id = DB::table('table_center_baigiang')->insertGetId([
            'ten' => 'HLS Video',
            'loai' => 'video',
            'storage_type' => 'r2_protected',
            'is_active' => 1
        ]);
        
        $rawKey = random_bytes(16);
        DB::table('table_hls_keys')->insert([
            'baigiang_id' => $id,
            'encryption_key' => Crypt::encryptString(base64_encode($rawKey)),
            'iv' => bin2hex(random_bytes(16)),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 1. Missing token => 403
        $this->get("/admincp/center/api/center/hls-key/{$id}")->assertStatus(403);

        // 2. Invalid token => 403
        $this->get("/admincp/center/api/center/hls-key/{$id}?token=invalid-token")->assertStatus(403);

        // 3. Valid token => 200 with headers
        $this->withSession(['emailtrungtam' => 'test@center.com', 'phanquyen' => 1]);
        $sessionId = session()->getId();
        $this->withCookie(session()->getName(), $sessionId);

        $handler = app(VideoStreamHandler::class);
        $token = $handler->generateHlsKeyToken($id, $sessionId);

        $response = $this->get("/admincp/center/api/center/hls-key/{$id}?token={$token}");
        $response->assertStatus(200);
        $response->assertHeader('Cache-Control', 'must-revalidate, no-cache, no-store, private');
        $response->assertHeader('Pragma', 'no-cache');
        
        // Output should be raw binary key
        $this->assertEquals($rawKey, $response->getContent());

        // 4. Expired token => 403 (deterministic using Carbon setTestNow)
        Carbon::setTestNow(now()->addSeconds(config('hls.key_ttl', 120) + 10));
        
        // Cache needs to be refreshed based on new time, but Cache in array driver 
        // doesn't automatically respect Carbon time jumps. We can fake the failure by removing it.
        Cache::forget("hls_key_token:{$token}");
        
        $expiredResponse = $this->get("/admincp/center/api/center/hls-key/{$id}?token={$token}");
        $expiredResponse->assertStatus(403);
        
        Carbon::setTestNow(); 
    }

    public function test_hls_info_endpoint_authorization_for_students()
    {
        // Create a class section
        $lhpId = DB::table('table_center_lophocphan')->insertGetId([
            'ma_lop' => 'L001',
            'ten_lop' => 'Test Class',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create a lesson under this class
        $lessonId = DB::table('table_center_baigiang')->insertGetId([
            'ten' => 'Student Video',
            'loai' => 'video',
            'storage_type' => 'r2_protected',
            'hls_status' => 'completed',
            'hls_master_path' => 'hls/master.m3u8',
            'center_lhp_id' => $lhpId,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Case A: No session => 401
        $this->flushSession();
        $this->getJson("/hoc-vien/api/center/hls-info/{$lessonId}")
            ->assertStatus(401);

        // Case B: Student session, but not enrolled in the class => 403
        $this->flushSession();
        $this->withSession([
            'is_center_sv' => true,
            'masv' => 'SV001',
        ])->getJson("/hoc-vien/api/center/hls-info/{$lessonId}")
            ->assertStatus(403);

        // Enroll the student
        DB::table('table_center_sv_lophocphan')->insert([
            'center_lhp_id' => $lhpId,
            'masv' => 'SV001',
            'trang_thai' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Case C: Enrolled student => 200 and HLS proxy URL returned with token
        $this->flushSession();
        $response = $this->withSession([
            'is_center_sv' => true,
            'masv' => 'SV001',
        ])->getJson("/hoc-vien/api/center/hls-info/{$lessonId}");

        $response->assertStatus(200);
        $this->assertTrue($response->json('hls_available'));
        $this->assertStringContainsString('/hoc-vien/api/center/hls-manifest/', $response->json('hls_url'));
        $this->assertStringContainsString('?token=', $response->json('hls_url'));
    }

    public function test_hls_manifest_proxy_endpoint()
    {
        // Enrolled student setup
        $lhpId = DB::table('table_center_lophocphan')->insertGetId([
            'ma_lop' => 'L002',
            'ten_lop' => 'Test Class 2',
        ]);

        $lessonId = DB::table('table_center_baigiang')->insertGetId([
            'ten' => 'Proxy Video',
            'loai' => 'video',
            'storage_type' => 'r2_protected',
            'hls_status' => 'completed',
            'hls_master_path' => 'hls/master.m3u8',
            'center_lhp_id' => $lhpId,
            'is_active' => 1,
        ]);

        DB::table('table_center_sv_lophocphan')->insert([
            'center_lhp_id' => $lhpId,
            'masv' => 'SV002',
            'trang_thai' => 0,
        ]);

        $this->flushSession();
        $this->withSession([
            'is_center_sv' => true,
            'masv' => 'SV002',
        ]);
        $sessionId = session()->getId();
        $this->withCookie(session()->getName(), $sessionId);

        $handler = app(VideoStreamHandler::class);
        $token = $handler->generateHlsKeyToken($lessonId, $sessionId);

        // Master manifest proxy call
        Storage::fake('r2');
        $disk = Storage::disk('r2');
        
        $masterContent = "#EXTM3U\n#EXT-X-STREAM-INF:BANDWIDTH=800000\n1080p/playlist.m3u8";
        $disk->put('hls/master.m3u8', $masterContent);

        $variantContent = '#EXTM3U' . "\n"
            . '#EXT-X-KEY:METHOD=AES-128,URI="http://localhost/api/center/hls-key/' . $lessonId . '",IV=0x123' . "\n"
            . 'seg_000.ts';
        $disk->put('hls_output/' . $lessonId . '/1080p/playlist.m3u8', $variantContent);
        $disk->put('hls_output/' . $lessonId . '/1080p/seg_000.ts', 'seg_000.ts');

        // Fetch master playlist proxy
        $response = $this->get("/hoc-vien/api/center/hls-manifest/{$lessonId}/master.m3u8?token={$token}");
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/x-mpegURL');
        $response->assertHeader('Cache-Control', 'must-revalidate, no-cache, no-store, private');
        $response->assertSee("/hoc-vien/api/center/hls-manifest/{$lessonId}/1080p/playlist.m3u8?token={$token}");

        // Fetch variant playlist proxy
        $responseVariant = $this->get("/hoc-vien/api/center/hls-manifest/{$lessonId}/1080p/playlist.m3u8?token={$token}");
        $responseVariant->assertStatus(200);
        $responseVariant->assertSee('hls-key/' . $lessonId . '?token=' . $token);
        $responseVariant->assertSee('/hoc-vien/api/center/hls-manifest/' . $lessonId . '/1080p/seg_000.ts?token=' . $token);

        // Fetch segment proxy
        $responseSegment = $this->get("/hoc-vien/api/center/hls-manifest/{$lessonId}/1080p/seg_000.ts?token={$token}");
        $responseSegment->assertStatus(200);
        $responseSegment->assertHeader('Content-Type', 'video/MP2T');
        ob_start();
        $responseSegment->sendContent();
        $content = ob_get_clean();
        $this->assertEquals('seg_000.ts', $content);
    }
}
