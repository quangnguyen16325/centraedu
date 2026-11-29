<?php

namespace App\Handler\Center\Notification;

use App\Repository\Center\NotificationTemplateRepository;
use App\Validators\Request\NotificationTemplateValidator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use stdClass;

class NotificationTemplateHandler
{
    public function __construct(
        private readonly NotificationTemplateRepository $repository,
        private readonly NotificationTemplateValidator $validator
    ) {
    }

    /**
     * Create a notification template from a request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function storeFromRequest(Request $request): array
    {
        $validated = $this->validator->validateSaveRequest($request);
        $actor = $this->resolveActor($request);
        $now = Carbon::now();
        $data = array_merge($this->buildTemplateData($validated), [
            'created_by' => $actor,
            'updated_by' => $actor,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return [
            'id' => $this->repository->insert($data),
            'name' => $data['name'],
        ];
    }

    /**
     * Update a notification template from a request.
     *
     * @param int $id
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function updateFromRequest(int $id, Request $request): array
    {
        $this->findOrFail($id);
        $validated = $this->validator->validateSaveRequest($request);
        $data = array_merge($this->buildTemplateData($validated), [
            'updated_by' => $this->resolveActor($request),
            'updated_at' => Carbon::now(),
        ]);
        $this->repository->update($id, $data);

        return [
            'id' => $id,
            'name' => $data['name'],
        ];
    }

    /**
     * Delete a notification template and return its name.
     *
     * @param int $id
     *
     * @return string
     */
    public function destroy(int $id): string
    {
        $template = $this->findOrFail($id);
        $this->repository->delete($id);

        return (string)$template->name;
    }

    /**
     * Map validated input to template columns.
     *
     * @param array $validated
     *
     * @return array
     */
    private function buildTemplateData(array $validated): array
    {
        return [
            'name' => $validated['template_name'],
            'title' => $validated['template_title'],
            'content' => $validated['template_content'],
            'loai' => $validated['template_loai'],
            'default_target' => $validated['template_default_target'] ?? null,
        ];
    }

    /**
     * Find a template or abort with 404.
     *
     * @param int $id
     *
     * @return stdClass
     */
    private function findOrFail(int $id): stdClass
    {
        $template = $this->repository->findById($id);
        abort_if(!$template, 404);

        return $template;
    }

    /**
     * Resolve the signed-in identity used for audit columns.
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

        $actor = (string)($request->session()->get('email') ?: $request->session()->get('emailtrungtam'));

        return '' === $actor ? null : $actor;
    }
}
