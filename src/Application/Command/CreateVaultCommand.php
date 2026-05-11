<?php

declare(strict_types=1);

namespace App\Application\Command;

final readonly class CreateVaultCommand
{
    public function __construct(
        public string $name,
        public ?string $description,
        public int $organizationId,
    ) {}
}
