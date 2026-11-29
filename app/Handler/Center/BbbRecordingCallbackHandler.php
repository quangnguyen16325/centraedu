<?php

namespace App\Handler\Center;

use App\Constants\BbbRecordingConstants;
use App\Exceptions\BbbRecordingSessionNotFoundException;
use App\Services\Center\BbbRecordingService;
use App\Validators\Request\Api\BbbRecordingCallbackValidator;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use RuntimeException;

class BbbRecordingCallbackHandler
{
    public function __construct(
        private readonly BbbRecordingCallbackValidator $validator,
        private readonly BbbRecordingService $service
    ) {
    }

    /**
     * Handle a BBB recording callback.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array{status: int, body: array<string, mixed>}
     */
    public function handle(Request $request): array
    {
        $signature = (string)$request->header(
            BbbRecordingConstants::CALLBACK_SIGNATURE_HEADER,
            ''
        );

        if (!$this->service->hasValidSignature($request->getContent(), $signature)) {
            return [
                'status' => 401,
                'body' => ['error' => 'Invalid callback signature.'],
            ];
        }

        $payload = $this->validator->validate($request);

        try {
            $result = $this->service->storeCallback($payload);
        } catch (BbbRecordingSessionNotFoundException) {
            return [
                'status' => 404,
                'body' => ['error' => 'BigBlueButton session was not found.'],
            ];
        } catch (InvalidArgumentException $exception) {
            return [
                'status' => 422,
                'body' => ['error' => $exception->getMessage()],
            ];
        } catch (RuntimeException) {
            return [
                'status' => 409,
                'body' => ['error' => 'BigBlueButton recording callback could not be processed.'],
            ];
        }

        return [
            'status' => 200,
            'body' => [
                'status' => 'success',
                'recording_id' => $result['id'],
                'duplicate' => $result['duplicate'],
            ],
        ];
    }
}
