<?php

declare(strict_types=1);

namespace App\Application\Query;

use App\Domain\Entity\Secret;
use App\Domain\Repository\SecretRepositoryInterface;
use App\Domain\Service\EncryptionServiceInterface;

final class GetSecretHandler
{
    public function __construct(
        private SecretRepositoryInterface $secretRepository,
        private EncryptionServiceInterface $encryption,
    ) {}

    public function __invoke(GetSecretQuery $query): ?Secret
    {
        $secret = $this->secretRepository->findById($query->secretId);

        if ($secret !== null) {
            $secret->setValue(
                $this->encryption->decrypt($secret->getEncryptedValue(), $secret->getNonce())
            );
            if ($query->readById !== null) {
                $secret->markAsRead($query->readById);
            }
        }

        return $secret;
    }
}
