<?php

declare(strict_types=1);

namespace App\Application\Command;

use App\Domain\Entity\User;
use App\Domain\Exception\EntityNotFoundException;
use App\Domain\Repository\OrganizationRepositoryInterface;
use App\Domain\Repository\UserRepositoryInterface;
use App\Domain\Service\PasswordHasherInterface;

final class CreateUserHandler
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
        private OrganizationRepositoryInterface $organizationRepository,
        private PasswordHasherInterface $passwordHasher,
    ) {}

    public function __invoke(CreateUserCommand $command): User
    {
        $organization = $this->organizationRepository->findById($command->organizationId)
            ?? throw new EntityNotFoundException('Organization', $command->organizationId);

        $user = User::create($command->email, $organization);
        $user->setRoles($command->roles);
        $user->setPassword($this->passwordHasher->hash($command->plainPassword));

        $this->userRepository->save($user);

        return $user;
    }
}
