<?php

declare(strict_types=1);

namespace App\Application\Command;

final readonly class DeleteSecretCommand
{
    public function __construct(
        public int $secretId,
        public int $performedByUserId,
    ) {}
}
