<?php

namespace App\Shared\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface RepositoryInterface
{
    /**
     * Find a model by its primary key.
     */
    public function find(int $id): ?Model;

    /**
     * Find a model by its primary key or throw an exception.
     */
    public function findOrFail(int $id): Model;

    /**
     * Get all models.
     */
    public function all(): Collection;

    /**
     * Create a new model.
     */
    public function create(array $data): Model;

    /**
     * Update an existing model.
     */
    public function update(Model $model, array $data): Model;

    /**
     * Delete a model.
     */
    public function delete(Model $model): bool;

    /**
     * Search models with criteria.
     */
    public function search(array $criteria): Collection;
}

