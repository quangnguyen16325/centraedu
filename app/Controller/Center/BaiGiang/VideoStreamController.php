<?php

namespace App\Controller\Center\BaiGiang;

use App\Handler\Center\BaiGiang\VideoStreamHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VideoStreamController
{
    public function __construct(
        private readonly VideoStreamHandler $handler
    ) {
    }

    /**
     * Generate a reusable token for the stream endpoint.
     *
     * @param int $id
     *
     * @return JsonResponse
     */
    public function getStreamToken(int $id): JsonResponse
    {
        if (!session('is_center_sv') && !session('emailtrungtam')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $result = $this->handler->generateStreamToken($id, session()->getId());

        if (isset($result['error'])) {
            return response()->json(['error' => $result['error']], $result['status']);
        }

        return response()->json($result);
    }

    /**
     * Server-side proxy stream for protected videos.
     *
     * @param Request $request
     * @param int $id
     *
     * @return StreamedResponse|Response
     */
    public function stream(Request $request, int $id): StreamedResponse|Response
    {
        $token = $request->query('token');

        if ($token) {
            if (!$this->handler->validateStreamToken($token, $id)) {
                abort(403, 'Invalid or expired token');
            }
        } else {
            if (!session('is_center_sv') && !session('emailtrungtam')) {
                abort(401, 'Unauthorized');
            }
        }

        $lesson = $this->handler->findLesson($id);

        if (!$lesson) {
            abort(404, 'Video not found');
        }

        if (!$token) {
            if (!$this->handler->authorizeVideoAccess($lesson)) {
                abort(403, 'Access denied');
            }
        }

        return $this->handler->buildStreamResponse($lesson, $request->header('Range'));
    }

    /**
     * Generate a temporary signed URL for protected R2 videos (admin only).
     *
     * @param int $id
     *
     * @return JsonResponse
     */
    public function getSignedUrl(int $id): JsonResponse
    {
        if (!session('emailtrungtam')) {
            return response()->json(['error' => 'Admin access required'], 401);
        }

        $result = $this->handler->getSignedUrlData($id);

        if (isset($result['error'])) {
            return response()->json(['error' => $result['error']], $result['status'] ?? 500);
        }

        return response()->json($result);
    }

    /**
     * Admin preview with signed URL and R2 info.
     *
     * @param int $id
     *
     * @return JsonResponse
     */
    public function adminPreview(int $id): JsonResponse
    {
        if (!session('emailtrungtam')) {
            return response()->json(['error' => 'Admin access required'], 401);
        }

        $result = $this->handler->getAdminPreviewData($id);

        if (isset($result['error'])) {
            return response()->json(['error' => $result['error']], $result['status'] ?? 500);
        }

        return response()->json($result);
    }

    /**
     * Return HLS stream info including manifest URL and available qualities.
     *
     * @param int $id
     *
     * @return JsonResponse
     */
    public function hlsStreamInfo(int $id): JsonResponse
    {
        if (!session('is_center_sv') && !session('emailtrungtam')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $result = $this->handler->getHlsStreamInfo($id, session()->getId());

        if (isset($result['error'])) {
            return response()->json(['error' => $result['error']], $result['status'] ?? 500);
        }

        return response()->json($result);
    }

    /**
     * Serve the AES-128 encryption key for HLS segments.
     *
     * @param Request $request
     * @param int $id
     *
     * @return Response
     */
    public function hlsKeyEndpoint(Request $request, int $id): Response
    {
        $token = $request->query('token');
        $maskedToken = $token ? substr($token, 0, 6) . '...' : null;
        Log::info('hlsKeyEndpoint hit', ['id' => $id, 'token' => $maskedToken]);

        if (!$token) {
            Log::error('hlsKeyEndpoint: Missing token', ['id' => $id]);
            abort(403, 'Missing key token');
        }

        if (!$this->handler->validateHlsKeyToken($token, $id)) {
            abort(403, 'Invalid or expired key token');
        }

        $keyData = $this->handler->getHlsKey($id);

        if (null === $keyData) {
            abort(404, 'Key not found');
        }

        return response($keyData, 200, [
            'Content-Type' => 'application/octet-stream',
            'Content-Length' => strlen($keyData),
            'Cache-Control' => 'no-store, no-cache, must-revalidate, private',
            'Pragma' => 'no-cache',
            'X-Content-Type-Options' => 'nosniff',
            'Access-Control-Allow-Origin' => '*',
        ]);
    }

    /**
     * Manifest proxy endpoint for HLS playback.
     *
     * @param Request $request
     * @param int $id
     * @param string $labelOrMaster
     * @param string|null $playlist
     *
     * @return StreamedResponse|Response
     */
    public function hlsManifest(Request $request, int $id, string $labelOrMaster, ?string $playlist = null): StreamedResponse|Response
    {
        $token = $request->query('token');

        if (!$token || !$this->handler->validateHlsKeyToken($token, $id)) {
            abort(403, 'Invalid or expired manifest token');
        }

        $lesson = $this->handler->findLesson($id);

        if (!$lesson) {
            abort(404, 'Lesson not found');
        }

        $isCenter = (bool)config('app.is_center');
        $routePrefix = $request->is('admincp/*') ? '/admincp/center' : ($isCenter ? '/hoc-vien' : '/sv/center');

        if ($request->is('sv/center/*')) {
            $routePrefix = '/sv/center';
        } elseif ($request->is('hoc-vien/*')) {
            $routePrefix = '/hoc-vien';
        }

        return $this->handler->handleHlsManifest($id, $labelOrMaster, $playlist, $token, $routePrefix);
    }

    /**
     * Admin: re-trigger transcoding for a video.
     *
     * @param int $id
     *
     * @return JsonResponse
     */
    public function retranscode(int $id): JsonResponse
    {
        if (!session('emailtrungtam')) {
            return response()->json(['error' => 'Admin access required'], 401);
        }

        $result = $this->handler->retranscode($id);

        if (isset($result['error'])) {
            return response()->json(['error' => $result['error']], $result['status'] ?? 500);
        }

        return response()->json($result);
    }
}
