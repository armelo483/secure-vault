<?php

declare(strict_types=1);

namespace App\Application\Query;

final readonly class ListSecretsQuery
{
    public function __construct(
        public ?int $vaultId = null,
        public int $page = 1,
        public int $limit = 30,
    ) {}
}
