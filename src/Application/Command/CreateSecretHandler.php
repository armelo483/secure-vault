<?php

declare(strict_types=1);

namespace App\Application\Command;

use App\Domain\Entity\Secret;
use App\Domain\Exception\EntityNotFoundException;
use App\Domain\Exception\OrganizationMismatchException;
use App\Domain\Repository\SecretRepositoryInterface;
use App\Domain\Repository\UserRepositoryInterface;
use App\Domain\Repository\VaultRepositoryInterface;
use App\Domain\Service\EncryptionServiceInterface;

final class CreateSecretHandler
{
    public function __construct(
        private SecretRepositoryInterface $secretRepository,
        private VaultRepositoryInterface $vaultRepository,
        private UserRepositoryInterface $userRepository,
        private EncryptionServiceInterface $encryption,
    ) {}

    public function __invoke(CreateSecretCommand $command): Secret
    {
        $vault = $this->vaultRepository->findById($command->vaultId)
            ?? throw new EntityNotFoundException('Vault', $command->vaultId);

        $user = $this->userRepository->findById($command->performedByUserId)
            ?? throw new EntityNotFoundException('User', $command->performedByUserId);

        if ($vault->getOrganization()->getId() !== $user->getOrganization()->getId()) {
            throw new OrganizationMismatchException();
        }

        $encrypted = $this->encryption->encrypt($command->value ?? '');

        $secret = Secret::create(
            label: $command->label,
            encryptedValue: $encrypted->encryptedValue,
            nonce: $encrypted->nonce,
            vault: $vault,
            organization: $vault->getOrganization(),
            createdBy: $user,
        );
        $secret->setUsername($command->username);
        $secret->setUrl($command->url);
        $secret->setNotes($command->notes);

        $this->secretRepository->save($secret);

        return $secret;
    }
}
