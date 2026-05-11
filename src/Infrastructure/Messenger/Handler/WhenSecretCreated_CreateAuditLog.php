<?php

declare(strict_types=1);

namespace App\Infrastructure\Messenger\Handler;

use App\Application\EventHandler\AuditEventHandler;
use App\Domain\Event\SecretCreatedEvent;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class WhenSecretCreated_CreateAuditLog
{
    public function __construct(
        private AuditEventHandler $handler,
    ) {}

    public function __invoke(SecretCreatedEvent $event): void
    {
        $this->handler->handle(
            action: 'secret.created',
            entityType: 'Secret',
            entityId: $event->secretId,
            userId: $event->createdById,
            organizationId: $event->organizationId,
            metadata: ['label' => $event->label, 'vaultId' => $event->vaultId],
        );
    }
}
