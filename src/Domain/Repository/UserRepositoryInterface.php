<?php

declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Entity\Organization;
use App\Domain\Entity\User;

interface UserRepositoryInterface
{
    public function findById(int $id): ?User;

    public function findByEmail(string $email): ?User;

    /** @return User[] */
    public function findByOrganization(Organization $organization): array;

    public function save(User $user): void;
}
