<?php

declare(strict_types=1);

namespace App\Infrastructure\Security;

use App\Domain\Entity\Secret;
use App\Domain\Entity\User;
use App\Domain\Entity\Vault;
use App\Domain\Security\AuthorizationCheckerInterface;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface as SymfonyChecker;

final class SymfonyAuthorizationChecker implements AuthorizationCheckerInterface
{
    public function __construct(
        private SymfonyChecker $checker,
    ) {}

    public function canAccessVault(User $user, Vault $vault): bool
    {
        return $this->isSameOrg($user, $vault->getOrganization()->getId());
    }

    public function canEditVault(User $user, Vault $vault): bool
    {
        return $this->isSameOrg($user, $vault->getOrganization()->getId());
    }

    public function canDeleteVault(User $user, Vault $vault): bool
    {
        return $this->isAdmin($user) && $this->isSameOrg($user, $vault->getOrganization()->getId());
    }

    public function canAccessSecret(User $user, Secret $secret): bool
    {
        return $this->isSameOrg($user, $secret->getOrganization()->getId());
    }

    public function canEditSecret(User $user, Secret $secret): bool
    {
        if (!$this->isSameOrg($user, $secret->getOrganization()->getId())) {
            return false;
        }
        return $this->isAdmin($user) || $secret->getCreatedBy()->getId() === $user->getId();
    }

    public function canDeleteSecret(User $user, Secret $secret): bool
    {
        return $this->isAdmin($user) && $this->isSameOrg($user, $secret->getOrganization()->getId());
    }

    private function isSameOrg(User $user, ?int $targetOrgId): bool
    {
        return $user->getOrganization()->getId() === $targetOrgId;
    }

    private function isAdmin(User $user): bool
    {
        return in_array(User::ROLE_ADMIN, $user->getRoles(), true);
    }
}
