<?php

declare(strict_types=1);

namespace App\Infrastructure\Security\Voter;

use App\Domain\Entity\Secret;
use App\Domain\Security\AuthorizationCheckerInterface;
use App\Infrastructure\Security\SymfonyUserAdapter;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

final class SecretVoter extends Voter
{
    public const VIEW   = 'SECRET_VIEW';
    public const EDIT   = 'SECRET_EDIT';
    public const DELETE = 'SECRET_DELETE';

    public function __construct(
        private AuthorizationCheckerInterface $authChecker,
    ) {}

    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, [self::VIEW, self::EDIT, self::DELETE], true)
            && $subject instanceof Secret;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $adapter = $token->getUser();
        if (!$adapter instanceof SymfonyUserAdapter) {
            return false;
        }

        $user = $adapter->getDomainUser();

        /** @var Secret $secret */
        $secret = $subject;

        return match ($attribute) {
            self::VIEW   => $this->authChecker->canAccessSecret($user, $secret),
            self::EDIT   => $this->authChecker->canEditSecret($user, $secret),
            self::DELETE => $this->authChecker->canDeleteSecret($user, $secret),
            default      => false,
        };
    }
}
