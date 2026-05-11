<?php

declare(strict_types=1);

namespace App\Infrastructure\Messenger;

use App\Application\EventHandler\AuditEventHandler as ApplicationHandler;
use App\Infrastructure\Messenger\Message\AuditEvent;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class AuditEventHandler
{
    public function __construct(
        private ApplicationHandler $handler,
    ) {}

    public function __invoke(AuditEvent $event): void
    {
        $this->handler->handle(
            action: $event->action,
            entityType: $event->entityType,
            entityId: $event->entityId,
            userId: $event->userId,
            organizationId: $event->organizationId,
            metadata: $event->metadata,
        );
    }
}
