<?php

declare(strict_types=1);

namespace App\Infrastructure\ApiPlatform\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\Query\GetSecretQuery;
use App\Application\Query\ListSecretsQuery;
use App\Application\Command\CreateVaultCommand;
use App\Application\Query\GetSecretHandler;
use App\Application\Query\ListSecretsHandler;
use App\Domain\Repository\VaultRepositoryInterface;
use App\Infrastructure\ApiPlatform\Resource\VaultResource;
use App\Infrastructure\Security\SymfonyUserAdapter;
use Symfony\Bundle\SecurityBundle\Security;

final class VaultStateProvider implements ProviderInterface
{
    public function __construct(
        private VaultRepositoryInterface $vaultRepository,
        private Security $security,
    ) {}

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): object|array|null
    {
        $adapter = $this->security->getUser();
        if (!$adapter instanceof SymfonyUserAdapter) {
            return null;
        }

        $orgId = $adapter->getDomainUser()->getOrganization()->getId();

        if (isset($uriVariables['id'])) {
            $vault = $this->vaultRepository->findById((int) $uriVariables['id']);
            return $vault !== null ? $this->toResource($vault) : null;
        }

        $vaults = $this->vaultRepository->findByOrganizationId($orgId);
        return array_map($this->toResource(...), $vaults);
    }

    private function toResource(\App\Domain\Entity\Vault $vault): VaultResource
    {
        $r = new VaultResource();
        $r->id             = $vault->getId();
        $r->name           = $vault->getName();
        $r->description    = $vault->getDescription();
        $r->organizationId = $vault->getOrganization()->getId();
        $r->createdAt      = $vault->getCreatedAt();
        return $r;
    }
}
