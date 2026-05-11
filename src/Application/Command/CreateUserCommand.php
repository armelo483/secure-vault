<?php

declare(strict_types=1);

namespace App\Application\Command;

final readonly class CreateUserCommand
{
    public function __construct(
        public string $email,
        public string $plainPassword,
        public array $roles,
        public int $organizationId,
    ) {}
}
