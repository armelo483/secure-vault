<?php

declare(strict_types=1);

namespace App\Application\Query;

use App\Domain\Entity\Secret;
use App\Domain\Exception\EntityNotFoundException;
use App\Domain\Repository\SecretRepositoryInterface;
use App\Domain\Repository\VaultRepositoryInterface;
use App\Domain\Service\EncryptionServiceInterface;

final class ListSecretsHandler
{
    public function __construct(
        private SecretRepositoryInterface $secretRepository,
        private VaultRepositoryInterface $vaultRepository,
        private EncryptionServiceInterface $encryption,
    ) {}

    /**
     * @return Secret[]
     */
    public function __invoke(ListSecretsQuery $query): array
    {
        $offset = ($query->page - 1) * $query->limit;

        if ($query->vaultId !== null) {
            $vault = $this->vaultRepository->findById($query->vaultId)
                ?? throw new EntityNotFoundException('Vault', $query->vaultId);

            $secrets = $this->secretRepository->findByVault($vault, $query->limit, $offset);
        } else {
            $secrets = $this->secretRepository->findByVault(
                $this->vaultRepository->findById(0) ?? throw new EntityNotFoundException('Vault', 0),
                $query->limit,
                $offset,
            );
        }

        foreach ($secrets as $secret) {
            $secret->setValue(
                $this->encryption->decrypt($secret->getEncryptedValue(), $secret->getNonce())
            );
        }

        return $secrets;
    }
}
