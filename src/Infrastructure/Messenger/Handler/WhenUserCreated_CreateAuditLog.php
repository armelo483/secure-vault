<?php

declare(strict_types=1);

namespace App\Infrastructure\Messenger\Handler;

use App\Application\EventHandler\AuditEventHandler;
use App\Domain\Event\UserCreatedEvent;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class WhenUserCreated_CreateAuditLog
{
    public function __construct(
        private AuditEventHandler $handler,
    ) {}

    public function __invoke(UserCreatedEvent $event): void
    {
        $this->handler->handle(
            action: 'user.created',
            entityType: 'User',
            entityId: $event->userId,
            userId: $event->userId,
            organizationId: $event->organizationId,
            metadata: ['email' => $event->email],
        );
    }
}
