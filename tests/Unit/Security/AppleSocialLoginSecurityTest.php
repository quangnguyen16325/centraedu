<?php

namespace Tests\Unit\Security;

use App\Handler\Api\AuthHandler;
use App\Repository\Api\AuthApiRepository;
use App\Repository\Center\CenterLeadRepository;
use App\Services\Api\MobilePasswordResetService;
use App\Services\AppleTokenVerifier;
use App\Services\GoogleTokenVerifier;
use Exception;
use Firebase\JWT\JWT;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Mockery;
use Tests\TestCase;

class AppleSocialLoginSecurityTest extends TestCase
{
    private string $privateKeyPem;
    private array $jwk;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();

        $resource = openssl_pkey_new([
            'private_key_bits' => 2048,
            'private_key_type' => OPENSSL_KEYTYPE_RSA,
        ]);
        openssl_pkey_export($resource, $privateKeyPem);
        $details = openssl_pkey_get_details($resource);

        $this->privateKeyPem = $privateKeyPem;
        $this->jwk = [
            'kty' => 'RSA',
            'kid' => 'apple-test-kid-1',
            'use' => 'sig',
            'alg' => 'RS256',
            'n' => JWT::urlsafeB64Encode($details['rsa']['n']),
            'e' => JWT::urlsafeB64Encode($details['rsa']['e']),
        ];

        config()->set('services.apple.client_ids', ['com.igsol.kotora']);
        config()->set('services.apple.jwks_url', 'https://appleid.apple.com/auth/keys');
        config()->set('services.apple.jwks_cache_ttl', 3600);

        Http::fake([
            'https://appleid.apple.com/auth/keys' => Http::response(['keys' => [$this->jwk]], 200),
        ]);
    }

    public function testVerifiesValidAppleIdentityToken(): void
    {
        $jwt = $this->signAppleToken([
            'iss' => 'https://appleid.apple.com',
            'aud' => 'com.igsol.kotora',
            'sub' => '001234.abcdef.5678',
            'email' => 'student@example.com',
            'email_verified' => 'true',
            'iat' => time() - 10,
            'exp' => time() + 600,
        ]);

        $verifier = new AppleTokenVerifier();
        $claims = $verifier->verify($jwt, '001234.abcdef.5678');

        $this->assertSame('001234.abcdef.5678', $claims['apple_id']);
        $this->assertSame('student@example.com', $claims['email']);
        $this->assertTrue($claims['email_verified']);
    }

    public function testRejectsForgedAppleTokenSignature(): void
    {
        $otherKey = openssl_pkey_new([
            'private_key_bits' => 2048,
            'private_key_type' => OPENSSL_KEYTYPE_RSA,
        ]);
        openssl_pkey_export($otherKey, $attackerPrivatePem);

        $forgedJwt = JWT::encode([
            'iss' => 'https://appleid.apple.com',
            'aud' => 'com.igsol.kotora',
            'sub' => 'attacker-sub',
            'email' => 'victim@vku.udn.vn',
            'email_verified' => true,
            'iat' => time() - 10,
            'exp' => time() + 600,
        ], $attackerPrivatePem, 'RS256', 'apple-test-kid-1');

        $this->expectException(Exception::class);
        (new AppleTokenVerifier())->verify($forgedJwt);
    }

    public function testRejectsWrongAudienceIssuerExpiredAndSubjectMismatch(): void
    {
        $verifier = new AppleTokenVerifier();

        $cases = [
            'wrong_aud' => ['aud' => 'com.evil.app'],
            'wrong_iss' => ['iss' => 'https://evil.example.com'],
            'expired' => ['exp' => time() - 30],
            'unverified_email' => ['email_verified' => 'false'],
        ];

        foreach ($cases as $name => $override) {
            $jwt = $this->signAppleToken(array_merge([
                'iss' => 'https://appleid.apple.com',
                'aud' => 'com.igsol.kotora',
                'sub' => '001234.abcdef.5678',
                'email' => 'student@example.com',
                'email_verified' => true,
                'iat' => time() - 60,
                'exp' => time() + 600,
            ], $override));

            try {
                $verifier->verify($jwt);
                $this->fail("Case {$name} should have been rejected.");
            } catch (Exception $e) {
                $this->assertNotEmpty($e->getMessage());
            }
        }

        $validJwt = $this->signAppleToken([
            'iss' => 'https://appleid.apple.com',
            'aud' => 'com.igsol.kotora',
            'sub' => '001234.abcdef.5678',
            'email' => 'student@example.com',
            'email_verified' => true,
            'iat' => time() - 10,
            'exp' => time() + 600,
        ]);

        $this->expectException(Exception::class);
        $verifier->verify($validJwt, 'different-sub');
    }

    public function testAuthHandlerIgnoresSpoofedClientEmailAndUsesVerifiedAppleClaims(): void
    {
        $jwt = $this->signAppleToken([
            'iss' => 'https://appleid.apple.com',
            'aud' => 'com.igsol.kotora',
            'sub' => 'real-apple-sub',
            'email' => 'real@example.com',
            'email_verified' => true,
            'iat' => time() - 10,
            'exp' => time() + 600,
        ]);

        $leadRepo = Mockery::mock(CenterLeadRepository::class);
        $leadRepo->shouldReceive('attemptSocialLogin')
            ->once()
            ->with('apple', 'real-apple-sub', 'real@example.com', 'User Name', null)
            ->andReturn(['role' => 'student', 'authenticatable' => (object)[], 'profile' => []]);

        $handler = new AuthHandler(
            $leadRepo,
            Mockery::mock(GoogleTokenVerifier::class),
            new AppleTokenVerifier(),
            Mockery::mock(AuthApiRepository::class),
            Mockery::mock(MobilePasswordResetService::class)
        );

        $result = $handler->socialLogin(
            'apple',
            $jwt,
            'victim@vku.udn.vn',
            'User Name',
            null,
            'real-apple-sub'
        );

        $this->assertIsArray($result);
        $this->assertSame('student', $result['role']);
    }

    /**
     * Sign an Apple-format JWT with the test RSA private key.
     *
     * @param array $claims
     *
     * @return string
     */
    private function signAppleToken(array $claims): string
    {
        return JWT::encode($claims, $this->privateKeyPem, 'RS256', 'apple-test-kid-1');
    }
}
