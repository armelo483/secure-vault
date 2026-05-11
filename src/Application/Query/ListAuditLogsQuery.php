<?php

declare(strict_types=1);

namespace App\Application\Query;

final readonly class ListAuditLogsQuery
{
    public function __construct(
        public int $organizationId,
        public int $page = 1,
        public int $limit = 50,
    ) {}
}
