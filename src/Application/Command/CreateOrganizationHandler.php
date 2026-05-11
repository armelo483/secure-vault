<?php

declare(strict_types=1);

namespace App\Application\Command;

use App\Domain\Entity\Organization;
use App\Domain\Repository\OrganizationRepositoryInterface;

final readonly class CreateOrganizationHandler
{
    public function __construct(
        private OrganizationRepositoryInterface $organizationRepository,
    ) {}

    public function __invoke(CreateOrganizationCommand $command): Organization
    {
        $organization = new Organization($command->name);
        $this->organizationRepository->save($organization);

        return $organization;
    }
}
