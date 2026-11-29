<?php

namespace App\Repository\Contracts;

interface BaseRepositoryInterface
{
    /**
     * Find a record by ID
     */
    public function find($id, $with = []);

    /**
     * Find a record by ID or fail
     */
    public function findOrFail($id, $with = []);

    /**
     * Get all records
     */
    public function all($columns = ['*']);

    /**
     * Create a new record
     */
    public function create($attributes = []);

    /**
     * Update a record
     */
    public function update($id, $attributes = []);

    /**
     * Delete a record
     */
    public function delete($id);

    /**
     * Get paginated records
     */
    public function paginate($perPage = 15, $columns = ['*']);

    /**
     * Find records by criteria
     */
    public function findBy($field, $value);

    /**
     * Find first record by criteria
     */
    public function findOneBy($field, $value);
}
