<?php

declare(strict_types=1);

namespace App\Infrastructure\Messenger\Handler;

use App\Application\EventHandler\AuditEventHandler;
use App\Domain\Event\SecretReadEvent;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class WhenSecretRead_CreateAuditLog
{
    public function __construct(
        private AuditEventHandler $handler,
    ) {}

    public function __invoke(SecretReadEvent $event): void
    {
        $this->handler->handle(
            action: 'secret.read',
            entityType: 'Secret',
            entityId: $event->secretId,
            userId: $event->readById,
            organizationId: $event->organizationId,
        );
    }
}
