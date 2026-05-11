<?php

declare(strict_types=1);

namespace App\Application\Command;

final readonly class CreateSecretCommand
{
    public function __construct(
        public string $label,
        public ?string $username,
        public ?string $value,
        public ?string $url,
        public ?string $notes,
        public int $vaultId,
        public int $performedByUserId,
    ) {}
}
