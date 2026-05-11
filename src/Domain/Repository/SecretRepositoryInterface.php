<?php

declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Entity\Secret;
use App\Domain\Entity\Vault;

interface SecretRepositoryInterface
{
    public function findById(int $id): ?Secret;

    /**
     * @return Secret[]
     */
    public function findByVault(Vault $vault, int $limit = 30, int $offset = 0): array;

    public function save(Secret $secret): void;

    public function delete(Secret $secret): void;
}
