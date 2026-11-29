<?php

namespace App\Controller\Api\V1;

use App\Controller\Api\ApiController;
use App\Handler\Api\InfoApiHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InfoController extends ApiController
{
    public function __construct(
        private readonly InfoApiHandler $infoHandler
    ) {
    }

    /**
     * Get FAQ list.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function faq(Request $request): JsonResponse
    {
        $programId = $request->input('program_id');

        return $this->success($this->infoHandler->getFaqs($programId ? (int)$programId : null));
    }

    /**
     * Get program (training course) list.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function programs(Request $request): JsonResponse
    {
        return $this->success($this->infoHandler->getPrograms());
    }

    /**
     * Get program detail.
     *
     * @param int $id
     *
     * @return JsonResponse
     */
    public function programDetail(int $id): JsonResponse
    {
        $data = $this->infoHandler->getProgramDetail($id);

        if (!$data) {
            return $this->error('Chương trình không tồn tại', 404);
        }

        return $this->success($data);
    }

    /**
     * Get app info/about.
     *
     * @return JsonResponse
     */
    public function appInfo(): JsonResponse
    {
        return $this->success($this->infoHandler->getAppInfo());
    }

    /**
     * Get active company policies / terms & privacy list for mobile app.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function companyPolicies(Request $request): JsonResponse
    {
        $type = $request->query('type');

        return $this->success($this->infoHandler->getCompanyPolicies(is_string($type) ? $type : null));
    }

    /**
     * Get specific active policy by type or ID.
     *
     * @param string $typeOrId
     *
     * @return JsonResponse
     */
    public function companyPolicyDetail(string $typeOrId): JsonResponse
    {
        $policy = $this->infoHandler->getCompanyPolicyDetail($typeOrId);

        if (!$policy) {
            return $this->error('Không tìm thấy chính sách / điều khoản', 404);
        }

        return $this->success($policy);
    }
}
