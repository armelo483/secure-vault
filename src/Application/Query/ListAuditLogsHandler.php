<?php

declare(strict_types=1);

namespace App\Application\Query;

use App\Domain\Entity\AuditLog;
use App\Domain\Exception\EntityNotFoundException;
use App\Domain\Repository\AuditLogRepositoryInterface;
use App\Domain\Repository\OrganizationRepositoryInterface;

final class ListAuditLogsHandler
{
    public function __construct(
        private AuditLogRepositoryInterface $auditLogRepository,
        private OrganizationRepositoryInterface $organizationRepository,
    ) {}

    /**
     * @return AuditLog[]
     */
    public function __invoke(ListAuditLogsQuery $query): array
    {
        $organization = $this->organizationRepository->findById($query->organizationId)
            ?? throw new EntityNotFoundException('Organization', $query->organizationId);

        return $this->auditLogRepository->findByOrganization(
            $organization,
            $query->limit,
            ($query->page - 1) * $query->limit,
        );
    }
}
