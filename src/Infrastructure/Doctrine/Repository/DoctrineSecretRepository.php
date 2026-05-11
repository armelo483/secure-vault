<?php

declare(strict_types=1);

namespace App\Infrastructure\Doctrine\Repository;

use App\Domain\Entity\Secret;
use App\Domain\Entity\Vault;
use App\Domain\Repository\SecretRepositoryInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

final class DoctrineSecretRepository extends ServiceEntityRepository implements SecretRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Secret::class);
    }

    public function findById(int $id): ?Secret
    {
        return $this->find($id);
    }

    public function findByVault(Vault $vault, int $limit = 30, int $offset = 0): array
    {
        return $this->findBy(
            ['vault' => $vault],
            ['createdAt' => 'DESC'],
            $limit,
            $offset,
        );
    }

    public function save(Secret $secret): void
    {
        $this->getEntityManager()->persist($secret);
        $this->getEntityManager()->flush();
    }

    public function delete(Secret $secret): void
    {
        $this->getEntityManager()->remove($secret);
        $this->getEntityManager()->flush();
    }
}
