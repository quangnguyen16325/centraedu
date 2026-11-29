<?php

namespace App\Service\Center;

use chillerlan\QRCode\QRCode;
use Exception;
use Illuminate\Support\Facades\Log;
use PayOS\PayOS;

class PayOsService
{
    private ?PayOS $client = null;

    /**
     * Get or create PayOS client instance.
     *
     * @return PayOS|null
     */
    public function getClient(): ?PayOS
    {
        if ($this->client) {
            return $this->client;
        }

        $clientId = config('services.payos.client_id', env('PAYOS_CLIENT_ID', ''));
        $apiKey = config('services.payos.api_key', env('PAYOS_API_KEY', ''));
        $checksumKey = config('services.payos.checksum_key', env('PAYOS_CHECKSUM_KEY', ''));

        if (!$clientId || !$apiKey || !$checksumKey) {
            return null;
        }

        $this->client = new PayOS($clientId, $apiKey, $checksumKey);

        return $this->client;
    }

    /**
     * Check if PayOS is configured.
     *
     * @return bool
     */
    public function isConfigured(): bool
    {
        return null !== $this->getClient();
    }

    /**
     * Create a payment link via PayOS API.
     *
     * @param int $orderCode
     * @param int $amount
     * @param string $description
     * @param string $returnUrl
     * @param string $cancelUrl
     * @param array $items
     *
     * @return array|null
     */
    public function createPaymentLink(
        int $orderCode,
        int $amount,
        string $description,
        string $returnUrl,
        string $cancelUrl,
        array $items = []
    ): ?array {
        $client = $this->getClient();

        if (!$client) {
            return null;
        }

        $paymentData = [
            'orderCode' => $orderCode,
            'amount' => $amount,
            'description' => mb_substr($description, 0, 25),
            'returnUrl' => $returnUrl,
            'cancelUrl' => $cancelUrl,
        ];

        if (!empty($items)) {
            $paymentData['items'] = $items;
        }

        try {
            $response = $this->withoutProxy(fn () => $client->paymentRequests->create($paymentData, ['asArray' => true]));

            return [
                'checkoutUrl' => $response['checkoutUrl'] ?? null,
                'qrCode' => $this->buildQrImage($response['qrCode'] ?? null),
                'paymentLinkId' => $response['paymentLinkId'] ?? null,
                'bin' => $response['bin'] ?? null,
                'accountNumber' => $response['accountNumber'] ?? null,
                'accountName' => $response['accountName'] ?? null,
                'description' => $response['description'] ?? $description,
            ];
        } catch (Exception $e) {
            Log::error('[PayOS] Create payment link failed: ' . $e->getMessage());

            return null;
        }
    }

    /**
     * Get payment link info by order code.
     *
     * @param int $orderCode
     *
     * @return array|null
     */
    public function getPaymentInfo(int $orderCode): ?array
    {
        $client = $this->getClient();

        if (!$client) {
            return null;
        }

        try {
            $response = $this->withoutProxy(fn () => $client->paymentRequests->get($orderCode, ['asArray' => true]));

            return [
                'checkoutUrl' => $response['checkoutUrl'] ?? null,
                'qrCode' => $this->buildQrImage($response['qrCode'] ?? null),
                'status' => $response['status'] ?? null,
                'amount' => $response['amount'] ?? 0,
                'amountPaid' => $response['amountPaid'] ?? 0,
                'description' => $response['description'] ?? null,
                'bin' => $response['bin'] ?? null,
                'accountNumber' => $response['accountNumber'] ?? null,
                'accountName' => $response['accountName'] ?? null,
                'transactions' => $response['transactions'] ?? [],
            ];
        } catch (Exception $e) {
            Log::error('[PayOS] Get payment info failed: ' . $e->getMessage());

            return null;
        }
    }

    /**
     * Verify webhook data signature from PayOS.
     *
     * @param array $webhookBody
     *
     * @return array|null
     */
    public function verifyWebhookData(array $webhookBody): ?array
    {
        $client = $this->getClient();

        if (!$client) {
            return null;
        }

        try {
            return $client->verifyPaymentWebhookData($webhookBody);
        } catch (Exception $e) {
            Log::error('[PayOS] Webhook verification failed: ' . $e->getMessage());

            return null;
        }
    }

    /**
     * Cancel a payment link.
     *
     * @param int $orderCode
     *
     * @return bool
     */
    public function cancelPayment(int $orderCode): bool
    {
        $client = $this->getClient();

        if (!$client) {
            return false;
        }

        try {
            $this->withoutProxy(fn () => $client->cancelPaymentLink($orderCode));

            return true;
        } catch (Exception $e) {
            Log::error('[PayOS] Cancel payment failed: ' . $e->getMessage());

            return false;
        }
    }

    /**
     * Convert PayOS QR payload to an image source.
     *
     * @param string|null $qrCode
     *
     * @return string|null
     */
    private function buildQrImage(?string $qrCode): ?string
    {
        if (!$qrCode) {
            return null;
        }

        if (str_starts_with($qrCode, 'data:image') || str_starts_with($qrCode, 'http')) {
            return $qrCode;
        }

        try {
            return (new QRCode())->render($qrCode);
        } catch (Exception $e) {
            Log::warning('[PayOS] QR image render failed: ' . $e->getMessage());

            return null;
        }
    }

    /**
     * Run a PayOS SDK request without inherited local proxy settings.
     *
     * @param callable $callback
     *
     * @return mixed
     */
    private function withoutProxy(callable $callback)
    {
        $keys = ['HTTP_PROXY', 'HTTPS_PROXY', 'ALL_PROXY', 'http_proxy', 'https_proxy', 'all_proxy'];
        $previous = [];

        foreach ($keys as $key) {
            $previous[$key] = [
                'env' => getenv($key),
                'server' => $_SERVER[$key] ?? null,
                'env_array' => $_ENV[$key] ?? null,
            ];

            putenv($key);
            unset($_SERVER[$key], $_ENV[$key]);
        }

        try {
            return $callback();
        } finally {
            foreach ($previous as $key => $values) {
                false === $values['env'] ? putenv($key) : putenv($key . '=' . $values['env']);

                if (null === $values['server']) {
                    unset($_SERVER[$key]);
                } else {
                    $_SERVER[$key] = $values['server'];
                }

                if (null === $values['env_array']) {
                    unset($_ENV[$key]);
                } else {
                    $_ENV[$key] = $values['env_array'];
                }
            }
        }
    }
}
