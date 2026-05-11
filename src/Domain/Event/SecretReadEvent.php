<?php

declare(strict_types=1);

namespace App\Domain\Event;

final class SecretReadEvent extends DomainEvent
{
    public function __construct(
        public readonly int $secretId,
        public readonly int $organizationId,
        public readonly int $readById,
    ) {
        parent::__construct();
    }
}
