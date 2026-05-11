<?php

declare(strict_types=1);

namespace App\Infrastructure\EventSubscriber;

use App\Infrastructure\Security\SymfonyUserAdapter;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

final class OrganizationFilterSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private EntityManagerInterface $em,
        private Security $security,
    ) {}

    public static function getSubscribedEvents(): array
    {
        return [KernelEvents::REQUEST => 'onKernelRequest'];
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $adapter = $this->security->getUser();
        if (!$adapter instanceof SymfonyUserAdapter) {
            return;
        }

        $orgId = $adapter->getDomainUser()->getOrganization()->getId();

        $filter = $this->em->getFilters()->enable('organization_filter');
        $filter->setParameter('organization_id', $orgId, 'integer');
    }
}
