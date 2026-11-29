<?php

namespace App\Services\Center;

use App\Repository\Center\AiTutorRepository;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class AiLlmClientService
{
    public function __construct(
        private readonly AiTutorRepository $repository
    ) {
    }

    /**
     * Resolve effective AI provider configuration from database settings and config.
     *
     * @return array
     */
    public function getEffectiveConfig(): array
    {
        $dbSettings = $this->repository->getAiSettings();
        $providers = (array)config('ai.providers', []);

        $provider = trim((string)($dbSettings['ai.provider'] ?? config('ai.provider', 'groq')));

        if (!isset($providers[$provider])) {
            $provider = 'groq';
        }

        $meta = $providers[$provider] ?? [
            'label' => 'Groq Cloud',
            'driver' => 'openai_compat',
            'base_url' => 'https://api.groq.com/openai/v1',
            'default_model' => 'llama-3.3-70b-versatile',
        ];

        $apiKey = trim((string)($dbSettings['ai.api_key'] ?? ''));

        if ('' === $apiKey) {
            $apiKey = trim((string)config('ai.api_key', ''));
        }

        $model = trim((string)($dbSettings['ai.model'] ?? ''));

        if ('' === $model) {
            $model = trim((string)config('ai.model', '')) ?: (string)$meta['default_model'];
        }

        $baseUrl = trim((string)($dbSettings['ai.base_url'] ?? ''));

        if ('' === $baseUrl) {
            $baseUrl = trim((string)config('ai.base_url', '')) ?: (string)$meta['base_url'];
        }

        return [
            'provider' => $provider,
            'provider_label' => (string)$meta['label'],
            'driver' => (string)$meta['driver'],
            'api_key' => $apiKey,
            'has_api_key' => '' !== $apiKey || 'ollama' === $provider,
            'model' => $model,
            'base_url' => rtrim($baseUrl, '/'),
            'timeout' => (int)config('ai.timeout', 35),
            'temperature' => (float)config('ai.temperature', 0.35),
            'max_tokens' => (int)config('ai.max_tokens', 1400),
        ];
    }

    /**
     * Send a chat completion request to the configured LLM provider.
     *
     * @param string $systemPrompt
     * @param array $messages
     * @param array $options
     *
     * @return array
     */
    public function chat(string $systemPrompt, array $messages, array $options = []): array
    {
        $cfg = $this->getEffectiveConfig();

        if (!$cfg['has_api_key']) {
            return [
                'ok' => false,
                'content' => '',
                'provider' => 'local_rag',
                'model' => 'centra-rag-engine',
                'latency_ms' => 0,
                'error' => 'Chưa cấu hình AI API Key.',
            ];
        }

        $startedAt = microtime(true);

        try {
            if ('gemini' === $cfg['driver']) {
                return $this->callGemini($cfg, $systemPrompt, $messages, $options, $startedAt);
            }

            $result = $this->callOpenAiCompatible($cfg, $systemPrompt, $messages, $options, $startedAt);

            // Automatic failover to secondary fast Groq model if primary model hits rate limit (HTTP 429)
            if (!$result['ok'] && 'groq' === $cfg['provider'] && ($result['status'] ?? 0) === 429) {
                $fallbacks = array_values(array_diff(
                    ['qwen/qwen3.8-27b', 'openai/gpt-oss-20b'],
                    [$cfg['model']]
                ));

                foreach ($fallbacks as $fallbackModel) {
                    $retryCfg = $cfg;
                    $retryCfg['model'] = $fallbackModel;
                    $retryResult = $this->callOpenAiCompatible($retryCfg, $systemPrompt, $messages, $options, microtime(true));

                    if ($retryResult['ok']) {
                        return $retryResult;
                    }
                }
            }

            if (!$result['ok']) {
                Log::warning('Centra AI LLM request failed', [
                    'provider' => $cfg['provider'],
                    'model' => $cfg['model'],
                    'error' => $result['error'] ?? null,
                ]);
            }

            return $result;
        } catch (Throwable $e) {
            Log::warning('Centra AI LLM exception', [
                'provider' => $cfg['provider'],
                'model' => $cfg['model'],
                'error' => $e->getMessage(),
            ]);

            return [
                'ok' => false,
                'content' => '',
                'provider' => $cfg['provider'],
                'model' => $cfg['model'],
                'latency_ms' => (int)round((microtime(true) - $startedAt) * 1000),
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Test connectivity to the configured LLM provider.
     *
     * @return array
     */
    public function testConnection(): array
    {
        return $this->chat(
            'Bạn là trợ lý học tập của Centra Edu. Hãy trả lời ngắn gọn đúng 1 câu xác nhận kết nối thành công bằng tiếng Việt.',
            [['role' => 'user', 'content' => 'Xin chào, hãy xác nhận kết nối AI Centra Edu.']],
            ['max_tokens' => 450, 'temperature' => 0.1, 'reasoning_effort' => 'low']
        );
    }

    /**
     * Execute an OpenAI-compatible chat completion call (Groq, OpenRouter, OpenAI, Ollama).
     *
     * @param array $cfg
     * @param string $systemPrompt
     * @param array $messages
     * @param array $options
     * @param float $startedAt
     *
     * @return array
     */
    private function callOpenAiCompatible(
        array $cfg,
        string $systemPrompt,
        array $messages,
        array $options,
        float $startedAt
    ): array {
        $payloadMessages = [
            ['role' => 'system', 'content' => $systemPrompt],
        ];

        foreach ($messages as $msg) {
            $role = ($msg['role'] ?? 'user') === 'assistant' ? 'assistant' : 'user';
            $payloadMessages[] = [
                'role' => $role,
                'content' => (string)($msg['content'] ?? ''),
            ];
        }

        $headers = [
            'Content-Type' => 'application/json',
        ];

        if ('' !== $cfg['api_key']) {
            $headers['Authorization'] = 'Bearer ' . $cfg['api_key'];
        }

        if ('openrouter' === $cfg['provider']) {
            $headers['HTTP-Referer'] = (string)config('app.url', 'http://localhost:8001');
            $headers['X-Title'] = 'Centra Edu AI Tutor';
        }

        $body = [
            'model' => $cfg['model'],
            'messages' => $payloadMessages,
            'temperature' => (float)($options['temperature'] ?? $cfg['temperature']),
            'max_tokens' => (int)($options['max_tokens'] ?? $cfg['max_tokens']),
        ];

        if ('groq' === $cfg['provider'] && str_starts_with($cfg['model'], 'openai/gpt-oss')) {
            $body['reasoning_effort'] = (string)($options['reasoning_effort'] ?? 'medium');
        }

        if (!empty($options['json_mode']) && in_array($cfg['provider'], ['groq', 'openai'], true)) {
            $body['response_format'] = ['type' => 'json_object'];
        }

        $response = Http::timeout($cfg['timeout'])
            ->withHeaders($headers)
            ->post($cfg['base_url'] . '/chat/completions', $body);

        $latencyMs = (int)round((microtime(true) - $startedAt) * 1000);

        if (!$response->successful()) {
            $errorMsg = (string)data_get($response->json(), 'error.message', 'HTTP ' . $response->status());

            return [
                'ok' => false,
                'status' => $response->status(),
                'content' => '',
                'provider' => $cfg['provider'],
                'model' => $cfg['model'],
                'latency_ms' => $latencyMs,
                'error' => $errorMsg,
            ];
        }

        $content = trim((string)data_get($response->json(), 'choices.0.message.content', ''));

        if ('' === $content) {
            return [
                'ok' => false,
                'content' => '',
                'provider' => $cfg['provider'],
                'model' => $cfg['model'],
                'latency_ms' => $latencyMs,
                'error' => 'Mô hình trả về nội dung rỗng.',
            ];
        }

        return [
            'ok' => true,
            'content' => $content,
            'provider' => $cfg['provider'],
            'model' => $cfg['model'],
            'latency_ms' => $latencyMs,
            'error' => null,
        ];
    }

    /**
     * Execute a native Google Gemini generateContent API call.
     *
     * @param array $cfg
     * @param string $systemPrompt
     * @param array $messages
     * @param array $options
     * @param float $startedAt
     *
     * @return array
     */
    private function callGemini(
        array $cfg,
        string $systemPrompt,
        array $messages,
        array $options,
        float $startedAt
    ): array {
        $contents = [];

        foreach ($messages as $msg) {
            $contents[] = [
                'role' => ($msg['role'] ?? 'user') === 'assistant' ? 'model' : 'user',
                'parts' => [['text' => (string)($msg['content'] ?? '')]],
            ];
        }

        $generationConfig = [
            'temperature' => (float)($options['temperature'] ?? $cfg['temperature']),
            'maxOutputTokens' => (int)($options['max_tokens'] ?? $cfg['max_tokens']),
        ];

        if (!empty($options['json_mode'])) {
            $generationConfig['responseMimeType'] = 'application/json';
        }

        $endpoint = $cfg['base_url'] . '/models/' . rawurlencode($cfg['model']) . ':generateContent?key=' . rawurlencode($cfg['api_key']);

        $response = Http::timeout($cfg['timeout'])
            ->post($endpoint, [
                'systemInstruction' => [
                    'parts' => [['text' => $systemPrompt]],
                ],
                'contents' => $contents,
                'generationConfig' => $generationConfig,
            ]);

        $latencyMs = (int)round((microtime(true) - $startedAt) * 1000);

        if (!$response->successful()) {
            $errorMsg = (string)data_get($response->json(), 'error.message', 'HTTP ' . $response->status());

            return [
                'ok' => false,
                'content' => '',
                'provider' => $cfg['provider'],
                'model' => $cfg['model'],
                'latency_ms' => $latencyMs,
                'error' => $errorMsg,
            ];
        }

        $content = trim((string)data_get($response->json(), 'candidates.0.content.parts.0.text', ''));

        if ('' === $content) {
            return [
                'ok' => false,
                'content' => '',
                'provider' => $cfg['provider'],
                'model' => $cfg['model'],
                'latency_ms' => $latencyMs,
                'error' => 'Gemini trả về nội dung rỗng.',
            ];
        }

        return [
            'ok' => true,
            'content' => $content,
            'provider' => $cfg['provider'],
            'model' => $cfg['model'],
            'latency_ms' => $latencyMs,
            'error' => null,
        ];
    }
}
