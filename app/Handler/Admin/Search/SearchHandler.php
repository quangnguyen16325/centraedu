<?php

namespace App\Handler\Admin\Search;

use App\DTO\Admin\Search\SearchDTO;
use App\Handler\BaseHandler;
use App\Service\Admin\SearchService;

class SearchHandler extends BaseHandler
{
    private $searchService;

    public function __construct(SearchService $searchService)
    {
        $this->searchService = $searchService;
    }

    /**
     * Process search request
     */
    public function search(SearchDTO $dto): array
    {
        try {
            return $this->searchService->search($dto);
        } catch (\InvalidArgumentException $e) {
            $errors = json_decode($e->getMessage(), true);

            return [
                'success' => false,
                'errors' => $errors,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'errors' => [$e->getMessage()],
            ];
        }
    }

    /**
     * Format search results as HTML for AJAX response
     */
    public function searchAsHtml(SearchDTO $dto): string
    {
        $result = $this->search($dto);

        if (!$result['success']) {
            return '<ul><li>Invalid search query</li></ul>';
        }

        $html = '<ul>';

        if ('student' === $dto->type) {
            foreach ($result['results'] as $student) {
                $html .= sprintf(
                    "<li><a href='/admincp/nhapvai?masv=%s' target='_blank'>%s %s (%s)</a></li>",
                    $student->masv,
                    $student->hodem,
                    $student->ten,
                    $student->tenlop
                );
            }
        } else {
            foreach ($result['results'] as $teacher) {
                $html .= sprintf(
                    "<li><a href='/admincp/doi?email=%s' target='_blank'>%s %s %s</a></li>",
                    $teacher->username,
                    $teacher->chucdanh,
                    $teacher->hodem,
                    $teacher->ten
                );
            }
        }

        $html .= '</ul>';

        return $html;
    }
}
