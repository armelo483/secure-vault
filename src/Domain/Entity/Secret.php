<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Event\DomainEventAwareTrait;
use App\Domain\Event\SecretCreatedEvent;
use App\Domain\Event\SecretReadEvent;
use App\Domain\Event\SecretUpdatedEvent;
use App\Domain\Event\SecretDeletedEvent;
use DateTimeImmutable;

class Secret implements OrganizationOwnedInterface
{
    use DomainEventAwareTrait;
    private ?int $id = null;
    private string $label;
    private ?string $username = null;
    private string $encryptedValue;
    private string $nonce;
    private ?string $value = null;
    private ?string $url = null;
    private ?string $notes = null;
    private Vault $vault;
    private Organization $organization;
    private User $createdBy;
    private DateTimeImmutable $createdAt;
    private DateTimeImmutable $updatedAt;

    public function __construct(
        string $label,
        string $encryptedValue,
        string $nonce,
        Vault $vault,
        Organization $organization,
        User $createdBy,
    ) {
        $this->label = $label;
        $this->encryptedValue = $encryptedValue;
        $this->nonce = $nonce;
        $this->vault = $vault;
        $this->organization = $organization;
        $this->createdBy = $createdBy;
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    public function setLabel(string $label): self
    {
        $this->label = $label;
        return $this;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(?string $username): self
    {
        $this->username = $username;
        return $this;
    }

    public function getEncryptedValue(): string
    {
        return $this->encryptedValue;
    }

    public function setEncryptedValue(string $encryptedValue): self
    {
        $this->encryptedValue = $encryptedValue;
        return $this;
    }

    public function getNonce(): string
    {
        return $this->nonce;
    }

    public function setNonce(string $nonce): self
    {
        $this->nonce = $nonce;
        return $this;
    }

    public function getValue(): ?string
    {
        return $this->value;
    }

    public function setValue(?string $value): self
    {
        $this->value = $value;
        $this->updatedAt = new \DateTimeImmutable();
        return $this;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(?string $url): self
    {
        $this->url = $url;
        return $this;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function setNotes(?string $notes): self
    {
        $this->notes = $notes;
        return $this;
    }

    public function getVault(): Vault
    {
        return $this->vault;
    }

    public function setVault(Vault $vault): self
    {
        $this->vault = $vault;
        return $this;
    }

    public function getOrganization(): Organization
    {
        return $this->organization;
    }

    public function setOrganization(Organization $organization): self
    {
        $this->organization = $organization;
        return $this;
    }

    public function getCreatedBy(): User
    {
        return $this->createdBy;
    }

    public function setCreatedBy(User $createdBy): self
    {
        $this->createdBy = $createdBy;
        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public static function create(
        string $label,
        string $encryptedValue,
        string $nonce,
        Vault $vault,
        Organization $organization,
        User $createdBy,
    ): self {
        $secret = new self($label, $encryptedValue, $nonce, $vault, $organization, $createdBy);
        $secret->recordEvent(new SecretCreatedEvent(
            secretId: 0,
            label: $label,
            vaultId: $vault->getId() ?? 0,
            organizationId: $organization->getId() ?? 0,
            createdById: $createdBy->getId() ?? 0,
        ));
        return $secret;
    }

    public function markAsRead(int $readById): void
    {
        $this->recordEvent(new SecretReadEvent(
            secretId: $this->id ?? 0,
            organizationId: $this->organization->getId() ?? 0,
            readById: $readById,
        ));
    }

    public function update(int $updatedById): void
    {
        $this->updatedAt = new \DateTimeImmutable();
        $this->recordEvent(new SecretUpdatedEvent(
            secretId: $this->id ?? 0,
            organizationId: $this->organization->getId() ?? 0,
            updatedById: $updatedById,
        ));
    }

    public function markForDeletion(int $deletedById): void
    {
        $this->recordEvent(new SecretDeletedEvent(
            secretId: $this->id ?? 0,
            organizationId: $this->organization->getId() ?? 0,
            deletedById: $deletedById,
        ));
    }
}
