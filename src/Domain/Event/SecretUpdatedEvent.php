<?php

declare(strict_types=1);

namespace App\Domain\Event;

final class SecretUpdatedEvent extends DomainEvent
{
    public function __construct(
        public readonly int $secretId,
        public readonly int $organizationId,
        public readonly int $updatedById,
    ) {
        parent::__construct();
    }
}
