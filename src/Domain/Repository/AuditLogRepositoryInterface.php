<?php

declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Entity\AuditLog;
use App\Domain\Entity\Organization;

interface AuditLogRepositoryInterface
{
    public function findById(int $id): ?AuditLog;

    /** @return AuditLog[] */
    public function findByOrganization(Organization $organization, int $limit = 50, int $offset = 0): array;

    public function save(AuditLog $log): void;
}
