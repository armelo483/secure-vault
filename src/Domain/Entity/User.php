<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Event\DomainEventAwareTrait;
use App\Domain\Event\UserCreatedEvent;

class User
{
    use DomainEventAwareTrait;
    public const ROLE_ADMIN = 'ROLE_ADMIN';
    public const ROLE_MEMBER = 'ROLE_MEMBER';

    private ?int $id = null;
    private string $email;
    private string $password;
    private ?string $plainPassword = null;
    /** @var list<string> */
    private array $roles = [];
    private Organization $organization;
    private \DateTimeImmutable $createdAt;

    public function __construct(string $email, Organization $organization)
    {
        $this->email = $email;
        $this->organization = $organization;
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): self
    {
        $this->password = $password;
        return $this;
    }

    public function getPlainPassword(): ?string
    {
        return $this->plainPassword;
    }

    public function setPlainPassword(?string $plainPassword): self
    {
        $this->plainPassword = $plainPassword;
        return $this;
    }

    /** @return list<string> */
    public function getRoles(): array
    {
        $roles = $this->roles;
        $roles[] = 'ROLE_USER';
        return array_unique($roles);
    }

    /** @param list<string> $roles */
    public function setRoles(array $roles): self
    {
        $this->roles = $roles;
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

    public function eraseCredentials(): void
    {
        $this->plainPassword = null;
    }

    public static function create(string $email, Organization $organization): self
    {
        $user = new self($email, $organization);
        $user->recordEvent(new UserCreatedEvent(
            userId: 0,
            email: $email,
            organizationId: $organization->getId() ?? 0,
        ));
        return $user;
    }
}
