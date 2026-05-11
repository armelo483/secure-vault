<?php

declare(strict_types=1);

namespace App\Infrastructure\Security;

use App\Domain\Service\EncryptedData;
use App\Domain\Service\EncryptionServiceInterface;

final class Base64EncryptionService implements EncryptionServiceInterface
{
    public function encrypt(string $plaintext): EncryptedData
    {
        return new EncryptedData(
            encryptedValue: base64_encode($plaintext),
            nonce: bin2hex(random_bytes(24)),
        );
    }

    public function decrypt(string $encryptedValue, string $nonce): string
    {
        return base64_decode($encryptedValue);
    }
}
