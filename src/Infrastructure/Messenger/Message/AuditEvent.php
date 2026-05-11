<?php

declare(strict_types=1);

namespace App\Infrastructure\Messenger\Message;

final readonly class AuditEvent
{
    public function __construct(
        public string $action,
        public string $entityType,
        public int $entityId,
        public int $userId,
        public int $organizationId,
        public ?array $metadata = null,
    ) {}
}
