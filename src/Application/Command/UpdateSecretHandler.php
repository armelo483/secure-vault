<?php

declare(strict_types=1);

namespace App\Application\Command;

use App\Domain\Entity\Secret;
use App\Domain\Exception\AccessDeniedException;
use App\Domain\Exception\EntityNotFoundException;
use App\Domain\Repository\SecretRepositoryInterface;
use App\Domain\Repository\UserRepositoryInterface;
use App\Domain\Security\AuthorizationCheckerInterface;
use App\Domain\Service\EncryptionServiceInterface;

final class UpdateSecretHandler
{
    public function __construct(
        private SecretRepositoryInterface $secretRepository,
        private UserRepositoryInterface $userRepository,
        private AuthorizationCheckerInterface $authorizationChecker,
        private EncryptionServiceInterface $encryption,
    ) {}

    public function __invoke(UpdateSecretCommand $command): Secret
    {
        $secret = $this->secretRepository->findById($command->secretId)
            ?? throw new EntityNotFoundException('Secret', $command->secretId);

        $user = $this->userRepository->findById($command->performedByUserId)
            ?? throw new EntityNotFoundException('User', $command->performedByUserId);

        if (!$this->authorizationChecker->canEditSecret($user, $secret)) {
            throw new AccessDeniedException('You cannot edit this secret.');
        }

        $secret->setLabel($command->label);
        $secret->setUsername($command->username);
        $secret->setUrl($command->url);
        $secret->setNotes($command->notes);

        if ($command->value !== null) {
            $encrypted = $this->encryption->encrypt($command->value);
            $secret->setEncryptedValue($encrypted->encryptedValue);
            $secret->setNonce($encrypted->nonce);
        }

        $secret->update($command->performedByUserId);

        $this->secretRepository->save($secret);

        return $secret;
    }
}
