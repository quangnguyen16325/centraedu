<?php

namespace App\Repository;

use App\Repository\Contracts\BaseRepositoryInterface;
use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository implements BaseRepositoryInterface
{
    protected $model;

    public function __construct()
    {
        $this->setModelClass();
    }

    /**
     * Get the model class name (override in child classes that use getModel pattern)
     * Returns empty string by default for repos that use constructor injection
     */
    public function getModel()
    {
        return '';
    }

    /**
     * Set the model instance from the class name
     */
    public function setModelClass()
    {
        $modelClass = $this->getModel();

        if (!empty($modelClass)) {
            $this->model = app()->make($modelClass);
        }
    }

    /**
     * Find a record by ID
     */
    public function find($id, $with = [])
    {
        return $this->model->find($id);
    }

    /**
     * Find a record by ID or fail
     */
    public function findOrFail($id, $with = [])
    {
        return $this->model->findOrFail($id);
    }

    /**
     * Get all records
     */
    public function all($columns = ['*'])
    {
        return $this->model->all($columns);
    }

    /**
     * Create a new record
     */
    public function create($attributes = [])
    {
        return $this->model->create($attributes);
    }

    /**
     * Update a record
     */
    public function update($id, $attributes = [])
    {
        $record = $this->findOrFail($id);

        return $record->update($attributes);
    }

    /**
     * Delete a record
     */
    public function delete($id)
    {
        return $this->model->destroy($id) > 0;
    }

    /**
     * Get paginated records
     */
    public function paginate($perPage = 15, $columns = ['*'])
    {
        return $this->model->paginate($perPage, $columns);
    }

    /**
     * Find records by criteria
     */
    public function findBy($field, $value)
    {
        return $this->model->where($field, $value)->get();
    }

    /**
     * Find first record by criteria
     */
    public function findOneBy($field, $value)
    {
        return $this->model->where($field, $value)->first();
    }

    /**
     * Get the model instance (not the class name)
     */
    public function getModelInstance()
    {
        return $this->model;
    }

    /**
     * Set the model instance
     * If called with no arguments, resolves from getModel() (legacy pattern)
     */
    public function setModel($model = null)
    {
        if (null === $model) {
            $this->model = app()->make($this->getModel());
        } else {
            $this->model = $model;
        }

        return $this;
    }

    /**
     * Get paginated records with relations
     */
    public function getPaginate($withRelation = [], $orderBy = '', $withCount = [])
    {
        $query = $this->model->query();

        if (!empty($withRelation)) {
            $query = $query->with($withRelation);
        }

        if (!empty($withCount)) {
            $query = $query->withCount($withCount);
        }

        if (!empty($orderBy)) {
            $query = $query->orderByRaw($orderBy);
        }

        return $query->paginate();
    }

    /**
     * Get all records with relations
     */
    public function getAll($withRelation = [], $orderBy = '', $withCount = [])
    {
        $query = $this->model->query();

        if (!empty($withRelation)) {
            $query = $query->with($withRelation);
        }

        if (!empty($withCount)) {
            $query = $query->withCount($withCount);
        }

        if (!empty($orderBy)) {
            $query = $query->orderByRaw($orderBy);
        }

        return $query->get();
    }

    /**
     * Find one record by criteria
     */
    public function findOne($where = [], $with = [])
    {
        $query = $this->model->query();

        if (!empty($with)) {
            $query = $query->with($with);
        }

        if (!empty($where)) {
            $query = $query->where($where);
        }

        return $query->first();
    }

    /**
     * Eager load relations
     */
    public function with($relations)
    {
        return $this->model->with($relations);
    }

    /**
     * Begin a database transaction
     */
    protected function beginTransaction(): void
    {
        \DB::beginTransaction();
    }

    /**
     * Commit a database transaction
     */
    protected function commit(): void
    {
        \DB::commit();
    }

    /**
     * Rollback a database transaction
     */
    protected function rollback(): void
    {
        \DB::rollBack();
    }
}
