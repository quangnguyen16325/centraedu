<?php

namespace Tests\Unit\Security;

use App\Services\Center\HomeworkFileUrlGuard;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class HomeworkSsrfAndUploadSecurityTest extends TestCase
{
    private HomeworkFileUrlGuard $guard;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('filesystems.disks.r2.url', 'https://cdn.kotora.edu.vn');
        config()->set('filesystems.disks.r2.endpoint', 'https://acc123.r2.cloudflarestorage.com');
        config()->set('filesystems.disks.r2.bucket', 'edu-files');
        config()->set('filesystems.disks.public.url', 'https://daotao.vku.udn.vn/storage');
        config()->set('app.url', 'https://daotao.vku.udn.vn');

        $this->guard = new HomeworkFileUrlGuard();
    }

    public function testBlocksSsrfLoopbackMetadataArbitraryDomainsAndTraversal(): void
    {
        $blockedUrls = [
            'http://169.254.169.254/latest/meta-data/',
            'http://127.0.0.1:8080/admin',
            'http://localhost/server-status',
            'https://evil.com/r2.cloudflarestorage.com/shell.txt',
            'https://evil.com/?ref=https://cdn.kotora.edu.vn/a.pdf',
            'http://cdn.kotora.edu.vn/center/homework/a.pdf',
            'https://cdn.kotora.edu.vn/../../etc/passwd',
            'file:///etc/passwd',
            '/storage/../../.env',
        ];

        foreach ($blockedUrls as $url) {
            $this->assertNull($this->guard->resolveTrustedStorageTarget($url), "URL must be rejected: {$url}");
        }
    }

    public function testAllowsTrustedR2AndLocalStorageUrlsOnly(): void
    {
        $r2Target = $this->guard->resolveTrustedStorageTarget('https://cdn.kotora.edu.vn/center/homework/12/file.pdf');
        $this->assertSame(['disk' => 'r2', 'path' => 'center/homework/12/file.pdf'], $r2Target);

        $endpointTarget = $this->guard->resolveTrustedStorageTarget('https://acc123.r2.cloudflarestorage.com/edu-files/center/homework/rec.webm');
        $this->assertSame(['disk' => 'r2', 'path' => 'center/homework/rec.webm'], $endpointTarget);

        $localTarget = $this->guard->resolveTrustedStorageTarget('https://daotao.vku.udn.vn/storage/center/homework/a.pdf');
        $this->assertSame(['disk' => 'public', 'path' => 'center/homework/a.pdf'], $localTarget);

        $relativeTarget = $this->guard->resolveTrustedStorageTarget('/storage/center/homework/b.pdf');
        $this->assertSame(['disk' => 'public', 'path' => 'center/homework/b.pdf'], $relativeTarget);
    }

    public function testAudioDataUriAllowsSafeFormatsAndRejectsExecutableExtensions(): void
    {
        $valid = $this->guard->parseAllowedAudioDataUri('data:audio/webm;codecs=opus;base64,' . base64_encode('audio-bytes'));
        $this->assertSame('webm', $valid['extension']);
        $this->assertSame('audio-bytes', $valid['binary']);

        $mp3 = $this->guard->parseAllowedAudioDataUri('data:audio/mpeg;base64,' . base64_encode('mp3-bytes'));
        $this->assertSame('mp3', $mp3['extension']);

        foreach (['php', 'phtml', 'html', 'svg+xml'] as $badType) {
            try {
                $this->guard->parseAllowedAudioDataUri("data:audio/{$badType};base64," . base64_encode('<?php phpinfo();'));
                $this->fail("Audio subtype {$badType} must be rejected.");
            } catch (ValidationException $e) {
                $this->assertArrayHasKey('quiz_answers', $e->errors());
            }
        }
    }

    public function testBuildSafeUploadFilenameNeutralizesDangerousExtensionsAndTraversal(): void
    {
        $phpFile = $this->guard->buildSafeUploadFilename('../../shell.php', 'hw_1');
        $this->assertStringEndsWith('.bin', $phpFile);
        $this->assertStringNotContainsString('..', $phpFile);
        $this->assertStringNotContainsString('.php', $phpFile);

        $pdfFile = $this->guard->buildSafeUploadFilename('My Report (1).PDF', 'hw_1');
        $this->assertStringEndsWith('.pdf', $pdfFile);
        $this->assertMatchesRegularExpression('/^hw_1_[a-f0-9-]{36}\.pdf$/', $pdfFile);
    }
}
