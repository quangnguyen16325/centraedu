<?php

namespace App\Http\Middleware;

use App\Services\Center\TeacherProgramPreviewAccessService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTeacherProgramPreviewAccess
{
    public function __construct(
        private readonly TeacherProgramPreviewAccessService $accessService
    ) {
    }

    /**
     * Authorize an assessment preview through an assigned program.
     *
     * @param Request $request
     * @param Closure $next
     *
     * @return Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $programId = (int)$request->query('program_id');
        $itemId = (int)$request->route('id');
        $type = (string)$request->route('preview_type');

        abort_unless(
            session('is_center_gv')
                && $this->accessService->canPreview((string)session('emailgv'), $programId, $type, $itemId),
            403
        );

        return $next($request);
    }
}
