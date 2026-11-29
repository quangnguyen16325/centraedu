<?php

namespace App\Handler\Admin\Teacher;

use App\Handler\BaseHandler;
use App\DTO\Admin\Teacher\TeacherRoleDTO;
use App\Service\Admin\TeacherRoleService;
use Illuminate\Http\RedirectResponse;

class TeacherRoleHandler extends BaseHandler
{
    private $roleService;

    public function __construct(TeacherRoleService $roleService)
    {
        $this->roleService = $roleService;
    }

    /**
     * Create teacher role assignment
     */
    public function createRole(TeacherRoleDTO $dto): RedirectResponse
    {
        try {
            $result = $this->roleService->createRole($dto);

            return redirect()
                ->route('ad.getchucnangnhiemvuphong', $dto->slug)
                ->with(['flash_level' => 'success', 'flash_message' => $result['message']]);
        } catch (\InvalidArgumentException $e) {
            $errors = json_decode($e->getMessage(), true);

            return redirect()->back()->withErrors($errors)->withInput();
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with(['flash_level' => 'error', 'flash_message' => $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Update teacher role assignment
     */
    public function updateRole(TeacherRoleDTO $dto): RedirectResponse
    {
        try {
            $result = $this->roleService->updateRole($dto);

            return redirect()
                ->route('ad.getchucnangnhiemvuphong', $dto->slug)
                ->with(['flash_level' => 'success', 'flash_message' => $result['message']]);
        } catch (\InvalidArgumentException $e) {
            $errors = json_decode($e->getMessage(), true);

            return redirect()->back()->withErrors($errors)->withInput();
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with(['flash_level' => 'error', 'flash_message' => $e->getMessage()])
                ->withInput();
        }
    }
}
