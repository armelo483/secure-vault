<?php

declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Entity\Organization;
use App\Domain\Entity\Vault;

interface VaultRepositoryInterface
{
    public function findById(int $id): ?Vault;

    /** @return Vault[] */
    public function findByOrganization(Organization $organization): array;

    public function save(Vault $vault): void;

    public function delete(Vault $vault): void;
}
