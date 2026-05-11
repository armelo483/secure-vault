<?php

declare(strict_types=1);

namespace App\Domain\Security;

use App\Domain\Entity\Secret;
use App\Domain\Entity\User;
use App\Domain\Entity\Vault;

interface AuthorizationCheckerInterface
{
    public function canAccessVault(User $user, Vault $vault): bool;

    public function canEditVault(User $user, Vault $vault): bool;

    public function canDeleteVault(User $user, Vault $vault): bool;

    public function canAccessSecret(User $user, Secret $secret): bool;

    public function canEditSecret(User $user, Secret $secret): bool;

    public function canDeleteSecret(User $user, Secret $secret): bool;
}
