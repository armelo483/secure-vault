<?php

declare(strict_types=1);

namespace App\Tests\Unit\Infrastructure\Security;

use App\Infrastructure\Security\Base64EncryptionService;
use PHPUnit\Framework\TestCase;

final class Base64EncryptionServiceTest extends TestCase
{
    private Base64EncryptionService $service;

    protected function setUp(): void
    {
        $this->service = new Base64EncryptionService();
    }

    public function test_encrypt_returns_encrypted_data_with_nonce(): void
    {
        $result = $this->service->encrypt('my-secret-password');

        $this->assertNotEmpty($result->encryptedValue);
        $this->assertNotEmpty($result->nonce);
        $this->assertNotSame('my-secret-password', $result->encryptedValue);
    }

    public function test_decrypt_restores_original_plaintext(): void
    {
        $plaintext = 'super-secret-api-key';
        $encrypted = $this->service->encrypt($plaintext);

        $decrypted = $this->service->decrypt($encrypted->encryptedValue, $encrypted->nonce);

        $this->assertSame($plaintext, $decrypted);
    }

    public function test_two_encryptions_of_same_value_produce_different_nonces(): void
    {
        $a = $this->service->encrypt('same-value');
        $b = $this->service->encrypt('same-value');

        $this->assertNotSame($a->nonce, $b->nonce);
    }
}
