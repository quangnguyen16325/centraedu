<?php

namespace App\Services\Center;

use App\Constants\CenterNotificationConstants;
use App\Constants\CenterNotificationSettingConstants;
use App\Constants\EmailTemplateConstants;
use App\Jobs\SendNotificationEmailJob;
use App\Repository\Center\CompanyInfoRepository;
use App\Repository\Center\EmailTemplateRepository;
use App\Repository\Center\NotificationRecipientRepository;
use App\Repository\Center\NotificationRepository;
use App\Repository\Center\NotificationSettingRepository;
use Closure;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;
use InvalidArgumentException;
use stdClass;
use Throwable;

class CenterAutoNotificationService
{
    private array $settingCache = [];

    private ?string $brandName = null;

    public function __construct(
        private readonly NotificationSettingRepository $settingRepository,
        private readonly NotificationRecipientRepository $recipientRepository,
        private readonly EmailTemplateRepository $emailTemplateRepository,
        private readonly NotificationRepository $notificationRepository,
        private readonly CompanyInfoRepository $companyInfoRepository
    ) {
    }

    /**
     * Get the effective setting for one event and recipient type.
     *
     * @param string $event
     * @param string $recipient
     *
     * @return array
     */
    public function getSetting(string $event, string $recipient): array
    {
        $key = $event . ':' . $recipient;

        if (isset($this->settingCache[$key])) {
            return $this->settingCache[$key];
        }

        try {
            $row = $this->settingRepository->findSetting($event, $recipient);
        } catch (Throwable $e) {
            report($e);
            $row = null;
        }

        $this->settingCache[$key] = $row
            ? [
                'in_app' => (bool)$row->in_app_enabled,
                'email' => (bool)$row->email_enabled,
                'email_template_id' => $row->email_template_id ? (int)$row->email_template_id : null,
            ]
            : $this->defaultSetting($event, $recipient);

        return $this->settingCache[$key];
    }

    /**
     * Notify one student according to the event setting.
     *
     * @param string $event
     * @param string $masv
     * @param array $notification
     * @param array $variables
     * @param Closure|null $defaultEmailSender
     *
     * @return int|null
     */
    public function notifyStudent(
        string $event,
        string $masv,
        array $notification,
        array $variables = [],
        ?Closure $defaultEmailSender = null
    ): ?int {
        $notification['target'] = CenterNotificationConstants::TARGET_STUDENT;
        $notification['masv'] = $masv;

        return $this->dispatch(
            $event,
            CenterNotificationSettingConstants::RECIPIENT_STUDENT,
            $notification,
            $variables,
            fn (): Collection => collect([$this->recipientRepository->getStudentContact($masv)])->filter(),
            $defaultEmailSender
        );
    }

    /**
     * Notify every active student of a class according to the event setting.
     *
     * @param string $event
     * @param int $classId
     * @param array $notification
     * @param array $variables
     *
     * @return int|null
     */
    public function notifyClassStudents(string $event, int $classId, array $notification, array $variables = []): ?int
    {
        $notification['target'] = CenterNotificationConstants::TARGET_CLASS;
        $notification['center_lhp_id'] = $classId;

        return $this->dispatch(
            $event,
            CenterNotificationSettingConstants::RECIPIENT_STUDENT,
            $notification,
            $variables,
            fn (): Collection => $this->recipientRepository->getClassStudentContacts($classId)
        );
    }

    /**
     * Notify one teacher according to the event setting.
     *
     * @param string $event
     * @param int $teacherId
     * @param array $notification
     * @param array $variables
     *
     * @return int|null
     */
    public function notifyTeacher(string $event, int $teacherId, array $notification, array $variables = []): ?int
    {
        $notification['target'] = CenterNotificationConstants::TARGET_TEACHER_SINGLE;
        $notification['gv_id'] = $teacherId;

        return $this->dispatch(
            $event,
            CenterNotificationSettingConstants::RECIPIENT_TEACHER,
            $notification,
            $variables,
            fn (): Collection => collect([$this->recipientRepository->getTeacherContact($teacherId)])->filter()
        );
    }

    /**
     * Notify the main and assistant teachers of a class.
     *
     * @param string $event
     * @param int $classId
     * @param array $notification
     * @param array $variables
     *
     * @return void
     */
    public function notifyClassTeachers(string $event, int $classId, array $notification, array $variables = []): void
    {
        if (!$this->isEventEnabled($event, CenterNotificationSettingConstants::RECIPIENT_TEACHER)) {
            return;
        }

        foreach ($this->getClassTeacherIds($classId) as $teacherId) {
            $this->notifyTeacher($event, $teacherId, $notification + ['center_lhp_id' => $classId], $variables);
        }
    }

    /**
     * Notify a teacher found by email address.
     *
     * @param string $event
     * @param string $email
     * @param array $notification
     * @param array $variables
     *
     * @return int|null
     */
    public function notifyTeacherByEmail(string $event, string $email, array $notification, array $variables = []): ?int
    {
        if (!$this->isEventEnabled($event, CenterNotificationSettingConstants::RECIPIENT_TEACHER) || '' === trim($email)) {
            return null;
        }

        $teacher = $this->recipientRepository->findTeacherByEmail(trim($email));

        return $teacher ? $this->notifyTeacher($event, (int)$teacher->id, $notification, $variables) : null;
    }

    /**
     * Notify the student and, for class certificates, the class teachers about a new certificate.
     *
     * @param string $masv
     * @param string $certificateNo
     * @param string $certificateTitle
     * @param int|null $classId
     *
     * @return void
     */
    public function notifyCertificateIssued(
        string $masv,
        string $certificateNo,
        string $certificateTitle,
        ?int $classId = null
    ): void {
        $event = CenterNotificationSettingConstants::EVENT_CERTIFICATE;
        $variables = ['ten_chung_chi' => $certificateTitle, 'so_chung_chi' => $certificateNo];

        try {
            $this->notifyStudent($event, $masv, [
                'title' => CenterNotificationConstants::CERTIFICATE_NOTIFICATION_TITLE,
                'content' => sprintf(CenterNotificationConstants::CERTIFICATE_NOTIFICATION_CONTENT, $certificateTitle, $certificateNo),
                'loai' => CenterNotificationConstants::TYPE_SUCCESS,
            ], $variables);

            if (!$classId || !$this->isEventEnabled($event, CenterNotificationSettingConstants::RECIPIENT_TEACHER)) {
                return;
            }

            $class = $this->recipientRepository->getClassInfo($classId);
            $student = $this->recipientRepository->getStudentContact($masv);
            $studentName = trim((string)($student->hodem ?? '') . ' ' . (string)($student->ten ?? ''));
            $studentName = '' !== $studentName ? $studentName : $masv;
            $className = (string)($class->ten_lop ?? ('#' . $classId));

            $this->notifyClassTeachers($event, $classId, [
                'title' => sprintf(CenterNotificationSettingConstants::CERTIFICATE_TEACHER_TITLE, $className),
                'content' => sprintf(CenterNotificationSettingConstants::CERTIFICATE_TEACHER_CONTENT, $studentName, $certificateTitle, $certificateNo),
                'loai' => CenterNotificationConstants::TYPE_SUCCESS,
            ], array_merge($variables, ['ten_hoc_vien' => $studentName, 'ten_lop' => $className]));
        } catch (Throwable $e) {
            report($e);
        }
    }

    /**
     * Check whether an event sends anything to a recipient type.
     *
     * @param string $event
     * @param string $recipient
     *
     * @return bool
     */
    public function isEventEnabled(string $event, string $recipient): bool
    {
        $setting = $this->getSetting($event, $recipient);

        return $setting['in_app'] || $setting['email'];
    }

    /**
     * Get class name and code used by notification messages.
     *
     * @param int $classId
     *
     * @return stdClass|null
     */
    public function getClassInfo(int $classId): ?stdClass
    {
        return $this->recipientRepository->getClassInfo($classId);
    }

    /**
     * Get an end-of-course exam used by notification messages.
     *
     * @param int $examId
     *
     * @return stdClass|null
     */
    public function getExamInfo(int $examId): ?stdClass
    {
        return $this->recipientRepository->getExamInfo($examId);
    }

    /**
     * Render a system template by replacing supported variables.
     *
     * @param stdClass $template
     * @param array $variables
     *
     * @return array
     */
    public function renderTemplate(stdClass $template, array $variables): array
    {
        $subject = (string)preg_replace_callback(
            EmailTemplateConstants::VARIABLE_PATTERN,
            static fn (array $matches): string => trim(preg_replace('/\s+/u', ' ', strip_tags((string)($variables[$matches[1]] ?? '')))),
            (string)$template->subject
        );
        $body = (string)preg_replace_callback(
            EmailTemplateConstants::VARIABLE_PATTERN,
            static fn (array $matches): string => nl2br(e((string)($variables[$matches[1]] ?? ''))),
            (string)$template->body
        );

        return ['subject' => trim($subject), 'body' => $body];
    }

    /**
     * Render a template with sample values for previews and test emails.
     *
     * @param stdClass $template
     * @param string $recipient
     *
     * @return array
     */
    public function renderSample(stdClass $template, string $recipient = CenterNotificationSettingConstants::RECIPIENT_STUDENT): array
    {
        return $this->renderTemplate($template, array_merge(
            $this->baseVariables($recipient),
            CenterNotificationSettingConstants::SAMPLE_VARIABLES
        ));
    }

    /**
     * Send a test email for one setting using sample values.
     *
     * @param string $recipient
     * @param int|null $templateId
     * @param string $email
     *
     * @throws InvalidArgumentException
     *
     * @return void
     */
    public function sendTestEmail(string $recipient, ?int $templateId, string $email): void
    {
        $template = $templateId ? $this->emailTemplateRepository->findActiveSystemTemplateById($templateId) : null;

        if ($templateId && !$template) {
            throw new InvalidArgumentException(CenterNotificationSettingConstants::MESSAGE_TEMPLATE_INVALID);
        }

        if ($template) {
            $rendered = $this->renderSample($template, $recipient);
            Mail::html($rendered['body'], static function ($message) use ($email, $rendered): void {
                $message->to($email)->subject($rendered['subject']);
            });

            return;
        }

        $sample = CenterNotificationSettingConstants::SAMPLE_VARIABLES;
        Mail::send('emails.center_notification', [
            'notifTitle' => $sample['tieu_de'],
            'notifContent' => $sample['noi_dung'],
        ], static function ($message) use ($email, $sample): void {
            $message->to($email)->subject($sample['tieu_de']);
        });
    }

    /**
     * Create the in-app notification and queue emails allowed by the setting.
     *
     * @param string $event
     * @param string $recipient
     * @param array $notification
     * @param array $variables
     * @param Closure $contactsResolver
     * @param Closure|null $defaultEmailSender
     *
     * @return int|null
     */
    private function dispatch(
        string $event,
        string $recipient,
        array $notification,
        array $variables,
        Closure $contactsResolver,
        ?Closure $defaultEmailSender = null
    ): ?int {
        $setting = $this->getSetting($event, $recipient);
        $notificationId = null;

        if ($setting['in_app']) {
            $notificationId = $this->createInAppNotification($notification, $setting['email']);
        }

        if ($setting['email']) {
            try {
                $this->queueEmails($recipient, $setting, $notification, $variables, $contactsResolver, $notificationId, $defaultEmailSender);
            } catch (Throwable $e) {
                report($e);
            }
        }

        return $notificationId;
    }

    /**
     * Insert the in-app notification row.
     *
     * @param array $notification
     * @param bool $withEmail
     *
     * @return int|null
     */
    private function createInAppNotification(array $notification, bool $withEmail): ?int
    {
        $now = now();
        $channels = [CenterNotificationConstants::CHANNEL_WEB];

        if ($withEmail) {
            $channels[] = CenterNotificationConstants::CHANNEL_EMAIL;
        }

        try {
            return $this->notificationRepository->create(array_merge([
                'loai' => CenterNotificationConstants::TYPE_INFO,
                'sent_by' => CenterNotificationConstants::SYSTEM_SENDER,
                'created_at' => $now,
                'updated_at' => $now,
            ], $notification, [
                'hinh_thuc' => implode(',', $channels),
            ]));
        } catch (Throwable $e) {
            report($e);

            return null;
        }
    }

    /**
     * Queue one email per recipient using the configured template.
     *
     * @param string $recipient
     * @param array $setting
     * @param array $notification
     * @param array $variables
     * @param Closure $contactsResolver
     * @param int|null $notificationId
     * @param Closure|null $defaultEmailSender
     *
     * @return void
     */
    private function queueEmails(
        string $recipient,
        array $setting,
        array $notification,
        array $variables,
        Closure $contactsResolver,
        ?int $notificationId,
        ?Closure $defaultEmailSender
    ): void {
        $template = $setting['email_template_id']
            ? $this->emailTemplateRepository->findActiveSystemTemplateById($setting['email_template_id'])
            : null;

        if (!$template && $defaultEmailSender) {
            $defaultEmailSender();

            return;
        }

        $title = (string)($notification['title'] ?? '');
        $content = (string)($notification['content'] ?? '');
        $variables = array_merge($this->baseVariables($recipient), [
            'tieu_de' => $title,
            'noi_dung' => $content,
        ], $variables);

        foreach ($contactsResolver() as $contact) {
            $email = trim((string)($contact->email ?? ''));

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                continue;
            }

            $name = trim((string)($contact->hodem ?? '') . ' ' . (string)($contact->ten ?? ''));
            $rendered = $template
                ? $this->renderTemplate($template, array_merge($variables, [
                    'ten_nguoi_nhan' => '' !== $name ? $name : CenterNotificationSettingConstants::RECIPIENT_FALLBACK_NAMES[$recipient],
                ]))
                : null;

            SendNotificationEmailJob::dispatch(
                [$email],
                $title,
                $content,
                $notificationId ?? 0,
                $rendered['subject'] ?? null,
                $rendered['body'] ?? null
            );
        }
    }

    /**
     * Build variables shared by every template.
     *
     * @param string $recipient
     *
     * @return array
     */
    private function baseVariables(string $recipient): array
    {
        return [
            'ten_nguoi_nhan' => CenterNotificationSettingConstants::RECIPIENT_FALLBACK_NAMES[$recipient] ?? '',
            'ten_trung_tam' => $this->resolveBrandName(),
            'duong_dan' => url(CenterNotificationSettingConstants::RECIPIENT_STUDENT === $recipient ? '/sv' : '/gv'),
            'ngay_gui' => now()->format(CenterNotificationSettingConstants::DATE_FORMAT),
        ];
    }

    /**
     * Resolve the center name from company settings.
     *
     * @return string
     */
    private function resolveBrandName(): string
    {
        if (null !== $this->brandName) {
            return $this->brandName;
        }

        try {
            $name = trim((string)($this->companyInfoRepository->getCompanyInfo()['name'] ?? ''));
        } catch (Throwable $e) {
            report($e);
            $name = '';
        }

        $this->brandName = '' !== $name ? $name : CenterNotificationSettingConstants::BRAND_FALLBACK;

        return $this->brandName;
    }

    /**
     * Get the default setting when no row is stored.
     *
     * @param string $event
     * @param string $recipient
     *
     * @return array
     */
    private function defaultSetting(string $event, string $recipient): array
    {
        foreach (CenterNotificationSettingConstants::DEFAULT_SETTINGS as $setting) {
            if ($setting['event_key'] === $event && $setting['recipient'] === $recipient) {
                return [
                    'in_app' => $setting['in_app_enabled'],
                    'email' => $setting['email_enabled'],
                    'email_template_id' => null,
                ];
            }
        }

        return ['in_app' => false, 'email' => false, 'email_template_id' => null];
    }

    /**
     * Get the distinct teacher ids assigned to a class.
     *
     * @param int $classId
     *
     * @return array
     */
    private function getClassTeacherIds(int $classId): array
    {
        $class = $this->recipientRepository->getClassInfo($classId);

        if (!$class) {
            return [];
        }

        return array_values(array_unique(array_filter([
            (int)($class->id_gv ?? 0),
            (int)($class->id_gv2 ?? 0),
        ])));
    }
}
