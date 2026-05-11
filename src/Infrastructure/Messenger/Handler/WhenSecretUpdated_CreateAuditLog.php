<?php

declare(strict_types=1);

namespace App\Infrastructure\Messenger\Handler;

use App\Application\EventHandler\AuditEventHandler;
use App\Domain\Event\SecretUpdatedEvent;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class WhenSecretUpdated_CreateAuditLog
{
    public function __construct(
        private AuditEventHandler $handler,
    ) {}

    public function __invoke(SecretUpdatedEvent $event): void
    {
        $this->handler->handle(
            action: 'secret.updated',
            entityType: 'Secret',
            entityId: $event->secretId,
            userId: $event->updatedById,
            organizationId: $event->organizationId,
        );
    }
}
