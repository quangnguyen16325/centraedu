<?php

namespace App\Controller\Admin\Search;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\SearchHandler;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SearchController extends AbstractAdminController
{
    public function __construct(
        private readonly SearchHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * AJAX search for students.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function searchStudents(Request $request): Response
    {
        $searchTerm = (string)$request->input('hoten', '');

        if (empty(trim($searchTerm))) {
            return response('', 200);
        }

        try {
            $data = $this->handler->searchStudents($searchTerm);
        } catch (Exception $e) {
            return response('', 500);
        }

        if (empty($data['results']) || $data['results']->isEmpty()) {
            return response('', 200);
        }

        $html = '<ul>';

        foreach ($data['results'] as $student) {
            $html .= sprintf(
                "<li><a href='/admincp/nhapvai?masv=%s' target='_blank'>%s %s (%s)</a></li>",
                htmlspecialchars($student->masv ?? ''),
                htmlspecialchars($student->hodem ?? ''),
                htmlspecialchars($student->ten ?? ''),
                htmlspecialchars($student->tenlop ?? '')
            );
        }
        $html .= '</ul>';

        return response($html, 200);
    }

    /**
     * AJAX search for teachers.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function searchTeachers(Request $request): Response
    {
        $searchTerm = (string)$request->input('hoten', '');

        if (empty(trim($searchTerm))) {
            return response('', 200);
        }

        try {
            $data = $this->handler->searchTeachers($searchTerm);
        } catch (Exception $e) {
            return response('', 500);
        }

        if (empty($data['results']) || $data['results']->isEmpty()) {
            return response('', 200);
        }

        $html = '<ul>';

        foreach ($data['results'] as $teacher) {
            $email = htmlspecialchars($teacher->email ?? '');
            $html .= sprintf(
                "<li><a href='/admincp/doi?email=%s' target='_blank'>%s %s %s</a></li>",
                $email,
                htmlspecialchars($teacher->chucdanh ?? ''),
                htmlspecialchars($teacher->hodem ?? ''),
                htmlspecialchars($teacher->ten ?? '')
            );
        }
        $html .= '</ul>';

        return response($html, 200);
    }
}
