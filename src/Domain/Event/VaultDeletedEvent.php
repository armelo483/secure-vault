<?php

declare(strict_types=1);

namespace App\Domain\Event;

final class VaultDeletedEvent extends DomainEvent
{
    public function __construct(
        public readonly int $vaultId,
        public readonly int $organizationId,
    ) {
        parent::__construct();
    }
}
