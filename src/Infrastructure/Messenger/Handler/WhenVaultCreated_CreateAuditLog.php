<?php

declare(strict_types=1);

namespace App\Infrastructure\Messenger\Handler;

use App\Application\EventHandler\AuditEventHandler;
use App\Domain\Event\VaultCreatedEvent;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class WhenVaultCreated_CreateAuditLog
{
    public function __construct(
        private AuditEventHandler $handler,
    ) {}

    public function __invoke(VaultCreatedEvent $event): void
    {
        $this->handler->handle(
            action: 'vault.created',
            entityType: 'Vault',
            entityId: $event->vaultId,
            userId: 0,
            organizationId: $event->organizationId,
            metadata: ['name' => $event->name],
        );
    }
}
