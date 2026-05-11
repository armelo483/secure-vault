<?php

declare(strict_types=1);

namespace App\Infrastructure\Messenger\Handler;

use App\Application\EventHandler\AuditEventHandler;
use App\Domain\Event\SecretDeletedEvent;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class WhenSecretDeleted_CreateAuditLog
{
    public function __construct(
        private AuditEventHandler $handler,
    ) {}

    public function __invoke(SecretDeletedEvent $event): void
    {
        $this->handler->handle(
            action: 'secret.deleted',
            entityType: 'Secret',
            entityId: $event->secretId,
            userId: $event->deletedById,
            organizationId: $event->organizationId,
        );
    }
}
