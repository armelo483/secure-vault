<?php

declare(strict_types=1);

namespace App\Domain\Event;

use DateTimeImmutable;

final readonly class SecretAccessedEvent
{
    public function __construct(
        public int $secretId,
        public int $userId,
        public int $organizationId,
        public DateTimeImmutable $occurredAt = new DateTimeImmutable(),
    ) {}
}
