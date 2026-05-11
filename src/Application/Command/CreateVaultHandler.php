<?php

declare(strict_types=1);

namespace App\Application\Command;

use App\Domain\Entity\Vault;
use App\Domain\Exception\EntityNotFoundException;
use App\Domain\Repository\OrganizationRepositoryInterface;
use App\Domain\Repository\VaultRepositoryInterface;

final class CreateVaultHandler
{
    public function __construct(
        private VaultRepositoryInterface $vaultRepository,
        private OrganizationRepositoryInterface $organizationRepository,
    ) {}

    public function __invoke(CreateVaultCommand $command): Vault
    {
        $organization = $this->organizationRepository->findById($command->organizationId)
            ?? throw new EntityNotFoundException('Organization', $command->organizationId);

        $vault = Vault::create($command->name, $organization);
        $vault->setDescription($command->description);

        $this->vaultRepository->save($vault);

        return $vault;
    }
}
