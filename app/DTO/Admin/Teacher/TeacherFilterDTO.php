<?php

namespace App\DTO\Admin\Teacher;

/**
 * DTO for teacher filtering and view options
 */
class TeacherFilterDTO
{
    /** @var string|null */
    public $search;

    /** @var int|null */
    public $donvi_id;

    /** @var string|null */
    public $chucdanh;

    /** @var string */
    public $mode;

    public function __construct(
        ?string $search = null,
        ?int $donvi_id = null,
        ?string $chucdanh = null,
        string $mode = 'table'
    ) {
        $this->search = $search;
        $this->donvi_id = $donvi_id;
        $this->chucdanh = $chucdanh;
        $this->mode = in_array($mode, ['table', 'card']) ? $mode : 'table';
    }

    /**
     * Create from request
     */
    public static function fromRequest(\Illuminate\Http\Request $request, ...$args): self
    {
        return new self(
            $request->query('search'),
            $request->query('donvi_id') ? (int) $request->query('donvi_id') : null,
            $request->query('chucdanh'),
            $request->query('mode', 'table')
        );
    }
}
