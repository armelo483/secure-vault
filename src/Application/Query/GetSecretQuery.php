<?php

declare(strict_types=1);

namespace App\Application\Query;

final readonly class GetSecretQuery
{
    public function __construct(
        public int $secretId,
        public ?int $readById = null,
    ) {}
}
