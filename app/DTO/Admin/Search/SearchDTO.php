<?php

namespace App\DTO\Admin\Search;

use App\DTO\BaseDTO;

class SearchDTO extends BaseDTO
{
    public $query;
    public $type; // 'student' or 'teacher'
    public $limit;

    public function __construct($query, $type = 'student', $limit = 50)
    {
        $this->query = $query;
        $this->type = $type;
        $this->limit = $limit;
    }

    public function toArray(): array
    {
        return [
            'query' => $this->query,
            'type' => $this->type,
            'limit' => $this->limit,
        ];
    }

    public function validate()
    {
        $errors = [];

        if (empty($this->query) || strlen($this->query) < 4) {
            $errors[] = 'Search query must be at least 4 characters';
        }

        if (!in_array($this->type, ['student', 'teacher'])) {
            $errors[] = 'Invalid search type';
        }

        return $errors;
    }

    /**
     * Parse full name into first name and last name
     *
     * @return array ['firstName' => string, 'lastName' => string]
     */
    public function parseName()
    {
        $parts = explode(' ', $this->query);

        if (count($parts) > 1) {
            $lastName = $parts[count($parts) - 1];
            $firstName = implode(' ', array_slice($parts, 0, -1));

            return [
                'firstName' => trim($firstName),
                'lastName' => trim($lastName),
            ];
        }

        return [
            'firstName' => '',
            'lastName' => trim($this->query),
        ];
    }
}
