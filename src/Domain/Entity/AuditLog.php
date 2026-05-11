<?php

declare(strict_types=1);

namespace App\Domain\Entity;

class AuditLog implements OrganizationOwnedInterface
{
    private ?int $id = null;
    private string $action;
    private string $entityType;
    private int $entityId;
    private User $performedBy;
    private Organization $organization;
    private ?array $metadata = null;
    private \DateTimeImmutable $createdAt;

    public function __construct(
        string $action,
        string $entityType,
        int $entityId,
        User $performedBy,
        Organization $organization,
    ) {
        $this->action = $action;
        $this->entityType = $entityType;
        $this->entityId = $entityId;
        $this->performedBy = $performedBy;
        $this->organization = $organization;
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAction(): string
    {
        return $this->action;
    }

    public function getEntityType(): string
    {
        return $this->entityType;
    }

    public function getEntityId(): int
    {
        return $this->entityId;
    }

    public function getPerformedBy(): User
    {
        return $this->performedBy;
    }

    public function getOrganization(): Organization
    {
        return $this->organization;
    }

    public function getMetadata(): ?array
    {
        return $this->metadata;
    }

    public function setMetadata(?array $metadata): self
    {
        $this->metadata = $metadata;
        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}
