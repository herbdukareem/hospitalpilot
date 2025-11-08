<?php

namespace App\Shared\Contracts;

interface ServiceInterface
{
    /**
     * Get the repository instance.
     */
    public function getRepository(): RepositoryInterface;
}

