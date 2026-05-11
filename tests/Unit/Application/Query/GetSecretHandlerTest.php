<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\Query;

use App\Application\Query\GetSecretHandler;
use App\Application\Query\GetSecretQuery;
use App\Domain\Entity\Organization;
use App\Domain\Entity\Secret;
use App\Domain\Entity\User;
use App\Domain\Entity\Vault;
use App\Domain\Event\SecretReadEvent;
use App\Domain\Repository\SecretRepositoryInterface;
use App\Domain\Service\EncryptionServiceInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class GetSecretHandlerTest extends TestCase
{
    private SecretRepositoryInterface&MockObject $secretRepo;
    private EncryptionServiceInterface&MockObject $encryption;
    private GetSecretHandler $handler;

    protected function setUp(): void
    {
        $this->secretRepo = $this->createMock(SecretRepositoryInterface::class);
        $this->encryption = $this->createMock(EncryptionServiceInterface::class);
        $this->handler    = new GetSecretHandler($this->secretRepo, $this->encryption);
    }

    public function test_returns_null_when_secret_not_found(): void
    {
        $this->secretRepo->method('findById')->willReturn(null);

        $result = ($this->handler)(new GetSecretQuery(999));

        $this->assertNull($result);
    }

    public function test_decrypts_secret_value(): void
    {
        $secret = $this->makeSecret('enc123', 'nonce456');

        $this->secretRepo->method('findById')->willReturn($secret);
        $this->encryption->method('decrypt')->with('enc123', 'nonce456')->willReturn('my-plain-password');

        $result = ($this->handler)(new GetSecretQuery(1));

        $this->assertSame('my-plain-password', $result->getValue());
    }

    public function test_records_secret_read_event_when_read_by_id_provided(): void
    {
        $secret = $this->makeSecret('enc', 'nonce');

        $this->secretRepo->method('findById')->willReturn($secret);
        $this->encryption->method('decrypt')->willReturn('plain');

        ($this->handler)(new GetSecretQuery(secretId: 1, readById: 42));

        $events = $secret->pullDomainEvents();
        $this->assertCount(1, $events);
        $this->assertInstanceOf(SecretReadEvent::class, $events[0]);
        $this->assertSame(42, $events[0]->readById);
    }

    public function test_does_not_record_read_event_when_no_reader_provided(): void
    {
        $secret = $this->makeSecret('enc', 'nonce');

        $this->secretRepo->method('findById')->willReturn($secret);
        $this->encryption->method('decrypt')->willReturn('plain');

        ($this->handler)(new GetSecretQuery(secretId: 1)); // readById absent

        $events = $secret->pullDomainEvents();
        $this->assertEmpty($events);
    }

    private function makeSecret(string $encryptedValue, string $nonce): Secret
    {
        $org   = new Organization('Acme');
        $user  = new User('alice@acme.com', $org);
        $vault = new Vault('Prod', $org);

        $secret = Secret::create('DB Pass', $encryptedValue, $nonce, $vault, $org, $user);
        $secret->pullDomainEvents(); // vide l'event SecretCreatedEvent de la création
        return $secret;
    }
}
