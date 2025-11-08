<?php

namespace App\Shared\Exceptions;

class ModuleAccessDeniedException extends HospitalPilotException
{
    public function __construct(string $moduleSlug)
    {
        parent::__construct(
            "You do not have access to the {$moduleSlug} module.",
            "MODULE_ACCESS_DENIED",
            403
        );
    }
}

