<?php

namespace App\Handler\Center\Notification;

use App\Constants\CenterNotificationSettingConstants;
use App\Constants\EmailTemplateConstants;
use App\Repository\Center\EmailTemplateRepository;
use App\Repository\Center\NotificationSettingRepository;
use App\Services\Center\CenterAutoNotificationService;
use App\Traits\JsonApiTrait;
use App\Validators\Request\NotificationSettingValidator;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use stdClass;
use Throwable;

class NotificationSettingHandler
{
    use JsonApiTrait;

    public function __construct(
        private readonly NotificationSettingRepository $repository,
        private readonly EmailTemplateRepository $emailTemplateRepository,
        private readonly NotificationSettingValidator $validator,
        private readonly CenterAutoNotificationService $autoNotificationService
    ) {
    }

    /**
     * Build data for the notification settings page.
     *
     * @return array
     */
    public function getIndexViewData(): array
    {
        $loadError = false;

        try {
            $rows = $this->repository->getAll()->keyBy(
                static fn (stdClass $row): string => $row->event_key . ':' . $row->recipient
            );
            $templates = $this->emailTemplateRepository->getActiveSystemTemplates();
        } catch (Throwable $e) {
            report($e);
            $rows = collect();
            $templates = collect();
            $loadError = true;
        }

        return [
            'pageTitle' => CenterNotificationSettingConstants::PAGE_TITLE,
            'pageSubtitle' => CenterNotificationSettingConstants::PAGE_SUBTITLE,
            'events' => $this->buildEventCards($rows),
            'templateOptions' => array_merge(
                [['value' => '', 'label' => CenterNotificationSettingConstants::DEFAULT_TEMPLATE_LABEL]],
                $templates->map(static fn (stdClass $template): array => [
                    'value' => (string)$template->id,
                    'label' => $template->name,
                ])->values()->all()
            ),
            'templateNames' => $templates->pluck('name', 'id')->all(),
            'emailTemplateIndexUrl' => route(EmailTemplateConstants::ROUTE_INDEX, ['category' => EmailTemplateConstants::CATEGORY_SYSTEM]),
            'updateRoute' => CenterNotificationSettingConstants::ROUTE_UPDATE,
            'testRoute' => CenterNotificationSettingConstants::ROUTE_TEST,
            'loadError' => $loadError,
        ];
    }

    /**
     * Save the settings matrix from a request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function updateFromRequest(Request $request): void
    {
        $settings = $this->validator->validateUpdate($request)['settings'] ?? [];
        $actor = $this->resolveActor($request);
        $now = Carbon::now();

        foreach (CenterNotificationSettingConstants::EVENTS as $event) {
            foreach (CenterNotificationSettingConstants::recipientsForEvent($event) as $recipient) {
                $input = $settings[$event][$recipient] ?? [];
                $templateId = $input['email_template_id'] ?? null;

                $this->repository->saveSetting($event, $recipient, [
                    'in_app_enabled' => (bool)($input['in_app'] ?? false),
                    'email_enabled' => (bool)($input['email'] ?? false),
                    'email_template_id' => $templateId ? (int)$templateId : null,
                    'updated_by' => $actor,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    /**
     * Send a test email for one setting and return a JSON response.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return JsonResponse
     */
    public function sendTestFromRequest(Request $request): JsonResponse
    {
        $validated = $this->validator->validateTestRequest($request);
        $templateId = $validated['email_template_id'] ?? null;

        try {
            $this->autoNotificationService->sendTestEmail(
                $validated['recipient'],
                $templateId ? (int)$templateId : null,
                $validated['email']
            );
        } catch (InvalidArgumentException $e) {
            return $this->jsonError($e->getMessage());
        } catch (Throwable $e) {
            report($e);

            return $this->jsonError(CenterNotificationSettingConstants::MESSAGE_TEST_FAILED);
        }

        return $this->jsonSuccess(sprintf(CenterNotificationSettingConstants::MESSAGE_TEST_SENT, $validated['email']));
    }

    /**
     * Build one card per event with its recipient settings.
     *
     * @param Collection $rows
     *
     * @return array
     */
    private function buildEventCards(Collection $rows): array
    {
        $cards = [];

        foreach (CenterNotificationSettingConstants::EVENTS as $event) {
            $recipients = [];

            foreach (CenterNotificationSettingConstants::recipientsForEvent($event) as $recipient) {
                $row = $rows->get($event . ':' . $recipient);
                $setting = $row
                    ? [
                        'in_app' => (bool)$row->in_app_enabled,
                        'email' => (bool)$row->email_enabled,
                        'email_template_id' => $row->email_template_id ? (string)$row->email_template_id : '',
                    ]
                    : $this->defaultSetting($event, $recipient);

                $recipients[$recipient] = array_merge($setting, [
                    'label' => CenterNotificationSettingConstants::RECIPIENT_LABELS[$recipient],
                    'trigger' => CenterNotificationSettingConstants::TRIGGER_DESCRIPTIONS[$event][$recipient],
                ]);
            }

            $cards[$event] = [
                'label' => CenterNotificationSettingConstants::EVENT_LABELS[$event],
                'icon' => CenterNotificationSettingConstants::EVENT_ICONS[$event],
                'variables' => CenterNotificationSettingConstants::variablesForEvent($event),
                'recipients' => $recipients,
            ];
        }

        return $cards;
    }

    /**
     * Get the default setting shown when no row is stored.
     *
     * @param string $event
     * @param string $recipient
     *
     * @return array
     */
    private function defaultSetting(string $event, string $recipient): array
    {
        $setting = $this->autoNotificationService->getSetting($event, $recipient);

        return [
            'in_app' => $setting['in_app'],
            'email' => $setting['email'],
            'email_template_id' => $setting['email_template_id'] ? (string)$setting['email_template_id'] : '',
        ];
    }

    /**
     * Resolve the signed-in identity used for the audit column.
     *
     * @param Request $request
     *
     * @return string|null
     */
    private function resolveActor(Request $request): ?string
    {
        if (!$request->hasSession()) {
            return null;
        }

        $actor = (string)($request->session()->get('email') ?: $request->session()->get('emailadmin'));

        return '' === $actor ? null : $actor;
    }
}
