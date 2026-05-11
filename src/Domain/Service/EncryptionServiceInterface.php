<?php

declare(strict_types=1);

namespace App\Domain\Service;

interface EncryptionServiceInterface
{
    public function encrypt(string $plaintext): EncryptedData;

    public function decrypt(string $encryptedValue, string $nonce): string;
}
