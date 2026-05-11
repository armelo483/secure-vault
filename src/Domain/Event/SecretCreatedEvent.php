<?php

declare(strict_types=1);

namespace App\Domain\Event;

final class SecretCreatedEvent extends DomainEvent
{
    public function __construct(
        public readonly int $secretId,
        public readonly string $label,
        public readonly int $vaultId,
        public readonly int $organizationId,
        public readonly int $createdById,
    ) {
        parent::__construct();
    }
}
