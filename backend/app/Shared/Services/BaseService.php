<?php

namespace App\Shared\Services;

use App\Shared\Contracts\RepositoryInterface;
use App\Shared\Contracts\ServiceInterface;

abstract class BaseService implements ServiceInterface
{
    /**
     * The repository instance.
     */
    protected RepositoryInterface $repository;

    /**
     * Create a new service instance.
     */
    public function __construct(RepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get the repository instance.
     */
    public function getRepository(): RepositoryInterface
    {
        return $this->repository;
    }
}

