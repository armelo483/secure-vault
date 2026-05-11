<?php

declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Entity\Organization;

interface OrganizationRepositoryInterface
{
    public function findById(int $id): ?Organization;

    /** @return Organization[] */
    public function findAll(): array;

    public function save(Organization $organization): void;

    public function delete(Organization $organization): void;
}
