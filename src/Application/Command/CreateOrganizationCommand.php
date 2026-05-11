<?php

declare(strict_types=1);

namespace App\Application\Command;

final readonly class CreateOrganizationCommand
{
    public function __construct(
        public string $name,
    ) {}
}
