<?php

declare(strict_types=1);

namespace App\Infrastructure\Doctrine\Repository;

use App\Domain\Entity\Organization;
use App\Domain\Entity\Vault;
use App\Domain\Repository\VaultRepositoryInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

final class DoctrineVaultRepository extends ServiceEntityRepository implements VaultRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Vault::class);
    }

    public function findById(int $id): ?Vault
    {
        return $this->find($id);
    }

    public function findByOrganization(Organization $organization): array
    {
        return $this->findBy(['organization' => $organization]);
    }

    public function save(Vault $vault): void
    {
        $this->getEntityManager()->persist($vault);
        $this->getEntityManager()->flush();
    }

    public function delete(Vault $vault): void
    {
        $this->getEntityManager()->remove($vault);
        $this->getEntityManager()->flush();
    }
}
