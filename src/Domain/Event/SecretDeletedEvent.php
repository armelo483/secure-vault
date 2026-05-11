<?php

declare(strict_types=1);

namespace App\Domain\Event;

final class SecretDeletedEvent extends DomainEvent
{
    public function __construct(
        public readonly int $secretId,
        public readonly int $organizationId,
        public readonly int $deletedById,
    ) {
        parent::__construct();
    }
}
