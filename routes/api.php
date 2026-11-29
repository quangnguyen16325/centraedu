<?php

use App\Constants\BbbConstants;
use App\Controller\Api\BbbMeetingEndedCallbackController;
use App\Controller\Api\BbbPresentationMaterialController;
use App\Controller\Api\BbbRecordingCallbackController;
use App\Controller\Api\BbbWebhookController;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\ValidateSignature;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post(
    'internal/bbb/recordings/completed',
    [BbbRecordingCallbackController::class, 'completed']
)->name('api.internal.bbb.recordings.completed');

Route::post(
    'internal/bbb/webhooks',
    [BbbWebhookController::class, 'handle']
)->name('api.internal.bbb.webhooks');

Route::get(
    'internal/bbb/meetings/{sessionId}/ended',
    [BbbMeetingEndedCallbackController::class, 'handle']
)->whereNumber('sessionId')->name('api.internal.bbb.meetings.ended');

Route::get(
    'internal/bbb/sessions/{sessionId}/materials/{materialId}/presentation.{extension}',
    [BbbPresentationMaterialController::class, 'download']
)->whereNumber('sessionId')->whereNumber('materialId')->whereIn('extension', BbbConstants::PRESENTATION_DOCUMENT_TYPES)
    ->middleware(ValidateSignature::class)
    ->name('api.internal.bbb.materials.download');

require __DIR__ . '/api_v1.php';
