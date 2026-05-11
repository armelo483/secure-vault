<?php

declare(strict_types=1);

namespace App\Domain\Event;

final class UserAuthenticatedEvent extends DomainEvent
{
    public function __construct(
        public readonly int $userId,
        public readonly int $organizationId,
    ) {
        parent::__construct();
    }
}
