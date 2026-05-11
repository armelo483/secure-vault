<?php

declare(strict_types=1);

namespace App\Application\Command;

use App\Domain\Exception\AccessDeniedException;
use App\Domain\Exception\EntityNotFoundException;
use App\Domain\Repository\SecretRepositoryInterface;
use App\Domain\Repository\UserRepositoryInterface;
use App\Domain\Security\AuthorizationCheckerInterface;

final class DeleteSecretHandler
{
    public function __construct(
        private SecretRepositoryInterface $secretRepository,
        private UserRepositoryInterface $userRepository,
        private AuthorizationCheckerInterface $authorizationChecker,
    ) {}

    public function __invoke(DeleteSecretCommand $command): void
    {
        $secret = $this->secretRepository->findById($command->secretId)
            ?? throw new EntityNotFoundException('Secret', $command->secretId);

        $user = $this->userRepository->findById($command->performedByUserId)
            ?? throw new EntityNotFoundException('User', $command->performedByUserId);

        if (!$this->authorizationChecker->canDeleteSecret($user, $secret)) {
            throw new AccessDeniedException('You cannot delete this secret.');
        }

        $secret->markForDeletion($command->performedByUserId);

        $this->secretRepository->delete($secret);
    }
}
