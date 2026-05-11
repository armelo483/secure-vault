<?php

declare(strict_types=1);

namespace App\Application\Command;

final readonly class UpdateSecretCommand
{
    public function __construct(
        public int $secretId,
        public string $label,
        public ?string $username,
        public ?string $value,
        public ?string $url,
        public ?string $notes,
        public int $performedByUserId,
    ) {}
}
