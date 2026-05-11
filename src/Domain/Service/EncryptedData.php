<?php

declare(strict_types=1);

namespace App\Domain\Service;

final readonly class EncryptedData
{
    public function __construct(
        public string $encryptedValue,
        public string $nonce,
    ) {}
}
