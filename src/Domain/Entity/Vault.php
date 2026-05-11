<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Event\DomainEventAwareTrait;
use App\Domain\Event\VaultCreatedEvent;
use DateTimeImmutable;

class Vault implements OrganizationOwnedInterface
{
    use DomainEventAwareTrait;
    private ?int $id = null;
    private string $name;
    private ?string $description = null;
    private Organization $organization;
    private DateTimeImmutable $createdAt;

    public function __construct(string $name, Organization $organization)
    {
        $this->name = $name;
        $this->organization = $organization;
        $this->createdAt = new DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;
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

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public static function create(string $name, Organization $organization): self
    {
        $vault = new self($name, $organization);
        $vault->recordEvent(new VaultCreatedEvent(
            vaultId: 0,
            name: $name,
            organizationId: $organization->getId() ?? 0,
        ));
        return $vault;
    }
}
