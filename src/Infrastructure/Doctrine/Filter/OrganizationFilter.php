<?php

declare(strict_types=1);

namespace App\Infrastructure\Doctrine\Filter;

use App\Domain\Entity\OrganizationOwnedInterface;
use Doctrine\ORM\Mapping\ClassMetadata;
use Doctrine\ORM\Query\Filter\SQLFilter;

final class OrganizationFilter extends SQLFilter
{
    public function addFilterConstraint(ClassMetadata $targetEntity, string $targetTableAlias): string
    {
        if (!$targetEntity->getReflectionClass()->implementsInterface(OrganizationOwnedInterface::class)) {
            return '';
        }

        return sprintf('%s.organization_id = %s', $targetTableAlias, $this->getParameter('organization_id'));
    }
}
