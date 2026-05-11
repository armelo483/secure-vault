<?php

declare(strict_types=1);

namespace App\Infrastructure\Security;

use App\Domain\Entity\User;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

final class SymfonyUserAdapter implements UserInterface, PasswordAuthenticatedUserInterface
{
    public function __construct(
        private User $domainUser,
    ) {}

    public function getDomainUser(): User
    {
        return $this->domainUser;
    }

    public function getUserIdentifier(): string
    {
        return $this->domainUser->getEmail();
    }

    public function getPassword(): string
    {
        return $this->domainUser->getPassword();
    }

    public function getRoles(): array
    {
        return $this->domainUser->getRoles();
    }

    public function eraseCredentials(): void
    {
        $this->domainUser->eraseCredentials();
    }
}
