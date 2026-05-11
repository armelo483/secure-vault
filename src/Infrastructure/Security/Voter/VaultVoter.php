<?php

declare(strict_types=1);

namespace App\Infrastructure\Security\Voter;

use App\Domain\Entity\Vault;
use App\Domain\Security\AuthorizationCheckerInterface;
use App\Infrastructure\Security\SymfonyUserAdapter;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

final class VaultVoter extends Voter
{
    public const VIEW = 'VAULT_VIEW';
    public const EDIT = 'VAULT_EDIT';
    public const DELETE = 'VAULT_DELETE';

    public function __construct(
        private AuthorizationCheckerInterface $authChecker,
    ) {}

    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, [self::VIEW, self::EDIT, self::DELETE], true)
            && $subject instanceof Vault;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $adapter = $token->getUser();
        if (!$adapter instanceof SymfonyUserAdapter) {
            return false;
        }

        $user = $adapter->getDomainUser();

        /** @var Vault $vault */
        $vault = $subject;

        return match ($attribute) {
            self::VIEW   => $this->authChecker->canAccessVault($user, $vault),
            self::EDIT   => $this->authChecker->canEditVault($user, $vault),
            self::DELETE => $this->authChecker->canDeleteVault($user, $vault),
            default      => false,
        };
    }
}
