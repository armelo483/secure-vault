<?php

declare(strict_types=1);

namespace App\Infrastructure\Doctrine\Repository;

use App\Domain\Entity\AuditLog;
use App\Domain\Entity\Organization;
use App\Domain\Repository\AuditLogRepositoryInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

final class DoctrineAuditLogRepository extends ServiceEntityRepository implements AuditLogRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AuditLog::class);
    }

    public function findById(int $id): ?AuditLog
    {
        return $this->find($id);
    }

    public function findByOrganization(Organization $organization, int $limit = 50, int $offset = 0): array
    {
        return $this->findBy(
            ['organization' => $organization],
            ['createdAt' => 'DESC'],
            $limit,
            $offset,
        );
    }

    public function save(AuditLog $log): void
    {
        $this->getEntityManager()->persist($log);
        $this->getEntityManager()->flush();
    }
}
