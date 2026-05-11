<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\Command;

use App\Application\Command\CreateSecretCommand;
use App\Application\Command\CreateSecretHandler;
use App\Domain\Entity\Organization;
use App\Domain\Entity\Secret;
use App\Domain\Entity\User;
use App\Domain\Entity\Vault;
use App\Domain\Exception\EntityNotFoundException;
use App\Domain\Exception\OrganizationMismatchException;
use App\Domain\Repository\SecretRepositoryInterface;
use App\Domain\Repository\UserRepositoryInterface;
use App\Domain\Repository\VaultRepositoryInterface;
use App\Domain\Service\EncryptedData;
use App\Domain\Service\EncryptionServiceInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class CreateSecretHandlerTest extends TestCase
{
    private VaultRepositoryInterface&MockObject $vaultRepo;
    private UserRepositoryInterface&MockObject $userRepo;
    private SecretRepositoryInterface&MockObject $secretRepo;
    private EncryptionServiceInterface&MockObject $encryption;
    private CreateSecretHandler $handler;

    protected function setUp(): void
    {
        $this->vaultRepo  = $this->createMock(VaultRepositoryInterface::class);
        $this->userRepo   = $this->createMock(UserRepositoryInterface::class);
        $this->secretRepo = $this->createMock(SecretRepositoryInterface::class);
        $this->encryption = $this->createMock(EncryptionServiceInterface::class);

        $this->handler = new CreateSecretHandler(
            $this->secretRepo,
            $this->vaultRepo,
            $this->userRepo,
            $this->encryption,
        );
    }

    public function test_creates_and_saves_secret(): void
    {
        $org   = new Organization('Acme');
        $user  = new User('alice@acme.com', $org);
        $vault = new Vault('Prod', $org);
        $this->setId($org, 1);

        $this->vaultRepo->method('findById')->willReturn($vault);
        $this->userRepo->method('findById')->willReturn($user);
        // EncryptedData est final readonly : on retourne une vraie instance, pas un mock
        $this->encryption->method('encrypt')->willReturn(new EncryptedData('enc123', 'nonce456'));
        $this->secretRepo->expects($this->once())->method('save');

        $command = new CreateSecretCommand('DB Pass', null, 'secret', null, null, 1, 1);
        $result  = ($this->handler)($command);

        $this->assertInstanceOf(Secret::class, $result);
        $this->assertSame('DB Pass', $result->getLabel());
        $this->assertSame('enc123', $result->getEncryptedValue());
    }

    public function test_throws_when_vault_not_found(): void
    {
        $this->vaultRepo->method('findById')->willReturn(null);

        $this->expectException(EntityNotFoundException::class);

        ($this->handler)(new CreateSecretCommand('x', null, 'v', null, null, 999, 1));
    }

    public function test_throws_when_user_not_found(): void
    {
        $org   = new Organization('Acme');
        $vault = new Vault('Prod', $org);
        $this->setId($org, 1);

        $this->vaultRepo->method('findById')->willReturn($vault);
        $this->userRepo->method('findById')->willReturn(null);

        $this->expectException(EntityNotFoundException::class);

        ($this->handler)(new CreateSecretCommand('x', null, 'v', null, null, 1, 999));
    }

    public function test_throws_when_user_and_vault_belong_to_different_orgs(): void
    {
        $acme  = new Organization('Acme');
        $beta  = new Organization('Beta');
        $this->setId($acme, 1);
        $this->setId($beta, 2);

        $vault = new Vault('Prod', $acme);
        $user  = new User('eve@beta.com', $beta);

        $this->vaultRepo->method('findById')->willReturn($vault);
        $this->userRepo->method('findById')->willReturn($user);
        $this->encryption->expects($this->never())->method('encrypt');

        $this->expectException(OrganizationMismatchException::class);

        ($this->handler)(new CreateSecretCommand('x', null, 'v', null, null, 1, 1));
    }

    private function setId(object $entity, int $id): void
    {
        $prop = new \ReflectionProperty($entity, 'id');
        $prop->setValue($entity, $id);
    }
}
