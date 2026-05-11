<?php

declare(strict_types=1);

namespace App\Infrastructure\Security;

use App\Domain\Repository\UserRepositoryInterface;
use Symfony\Component\Security\Core\Exception\UserNotFoundException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;

final class SymfonyUserProvider implements UserProviderInterface
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
    ) {}

    public function loadUserByIdentifier(string $identifier): UserInterface
    {
        $user = $this->userRepository->findByEmail($identifier);

        if ($user === null) {
            throw new UserNotFoundException(sprintf('User "%s" not found.', $identifier));
        }

        return new SymfonyUserAdapter($user);
    }

    public function refreshUser(UserInterface $user): UserInterface
    {
        if (!$user instanceof SymfonyUserAdapter) {
            throw new \InvalidArgumentException(sprintf('Expected %s, got %s.', SymfonyUserAdapter::class, $user::class));
        }

        $domainUser = $this->userRepository->findById($user->getDomainUser()->getId());

        if ($domainUser === null) {
            throw new UserNotFoundException('User not found.');
        }

        return new SymfonyUserAdapter($domainUser);
    }

    public function supportsClass(string $class): bool
    {
        return $class === SymfonyUserAdapter::class;
    }
}
