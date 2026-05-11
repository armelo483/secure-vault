<?php

declare(strict_types=1);

namespace App\Infrastructure\Messenger\Handler;

use App\Application\EventHandler\AuditEventHandler;
use App\Domain\Event\VaultDeletedEvent;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class WhenVaultDeleted_CreateAuditLog
{
    public function __construct(
        private AuditEventHandler $handler,
    ) {}

    public function __invoke(VaultDeletedEvent $event): void
    {
        $this->handler->handle(
            action: 'vault.deleted',
            entityType: 'Vault',
            entityId: $event->vaultId,
            userId: 0,
            organizationId: $event->organizationId,
        );
    }
}
