<?php

namespace App\View\Components\Center;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Pagination extends Component
{
    public function __construct(
        public readonly LengthAwarePaginator $paginator,
        public readonly array $query = [],
        public readonly string $itemLabel = 'mục'
    ) {
        $this->pages = $this->buildPages();
    }

    public array $pages;

    /**
     * Render the center pagination component.
     *
     * @return View
     */
    public function render(): View
    {
        return view('components.center.pagination');
    }

    /**
     * Build the visible page controls.
     *
     * @return array
     */
    private function buildPages(): array
    {
        $lastPage = $this->paginator->lastPage();
        $currentPage = $this->paginator->currentPage();
        $pageNumbers = [1, $lastPage, $currentPage - 1, $currentPage, $currentPage + 1];
        $pageNumbers = array_values(array_unique(array_filter(
            $pageNumbers,
            static fn (int $page): bool => $page >= 1 && $page <= $lastPage
        )));
        sort($pageNumbers);

        $pages = [];
        $previousPage = null;

        foreach ($pageNumbers as $page) {
            if (null !== $previousPage && $page > $previousPage + 1) {
                $pages[] = ['type' => 'ellipsis'];
            }

            $pages[] = [
                'type' => 'page',
                'number' => $page,
                'is_current' => $page === $currentPage,
                'is_edge' => 1 === $page || $page === $lastPage,
            ];
            $previousPage = $page;
        }

        return $pages;
    }
}
