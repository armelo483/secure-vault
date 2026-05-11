<?php

declare(strict_types=1);

namespace App\Domain\Event;

final class VaultCreatedEvent extends DomainEvent
{
    public function __construct(
        public readonly int $vaultId,
        public readonly string $name,
        public readonly int $organizationId,
    ) {
        parent::__construct();
    }
}
