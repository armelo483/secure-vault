<?php

declare(strict_types=1);

namespace App\Application\EventHandler;

use App\Domain\Entity\AuditLog;
use App\Domain\Exception\EntityNotFoundException;
use App\Domain\Repository\AuditLogRepositoryInterface;
use App\Domain\Repository\OrganizationRepositoryInterface;
use App\Domain\Repository\UserRepositoryInterface;

final class AuditEventHandler
{
    public function __construct(
        private AuditLogRepositoryInterface $auditLogRepository,
        private UserRepositoryInterface $userRepository,
        private OrganizationRepositoryInterface $organizationRepository,
    ) {}

    public function handle(
        string $action,
        string $entityType,
        int $entityId,
        int $userId,
        int $organizationId,
        ?array $metadata = null,
    ): void {
        $user = $this->userRepository->findById($userId)
            ?? throw new EntityNotFoundException('User', $userId);

        $organization = $this->organizationRepository->findById($organizationId)
            ?? throw new EntityNotFoundException('Organization', $organizationId);

        $log = new AuditLog($action, $entityType, $entityId, $user, $organization);
        $log->setMetadata($metadata);

        $this->auditLogRepository->save($log);
    }
}
