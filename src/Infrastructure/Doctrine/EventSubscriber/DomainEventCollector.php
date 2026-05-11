<?php

declare(strict_types=1);

namespace App\Infrastructure\Doctrine\EventSubscriber;

use Doctrine\Common\EventSubscriber;
use Doctrine\ORM\Events;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Doctrine\ORM\Event\PostFlushEventArgs;
use Symfony\Component\Messenger\MessageBusInterface;

final class DomainEventCollector implements EventSubscriber
{
    /** @var object[] */
    private array $entities = [];

    public function __construct(
        private MessageBusInterface $eventBus,
    ) {}

    public function getSubscribedEvents(): array
    {
        return [Events::postPersist, Events::postUpdate, Events::postRemove, Events::postFlush];
    }

    public function postPersist(LifecycleEventArgs $args): void
    {
        $this->collectEntity($args->getObject());
    }

    public function postUpdate(LifecycleEventArgs $args): void
    {
        $this->collectEntity($args->getObject());
    }

    public function postRemove(LifecycleEventArgs $args): void
    {
        $this->collectEntity($args->getObject());
    }

    public function postFlush(PostFlushEventArgs $args): void
    {
        foreach ($this->entities as $entity) {
            foreach ($entity->pullDomainEvents() as $event) {
                $this->eventBus->dispatch($event);
            }
        }
        $this->entities = [];
    }

    private function collectEntity(object $entity): void
    {
        if (method_exists($entity, 'pullDomainEvents')) {
            $this->entities[] = $entity;
        }
    }
}
