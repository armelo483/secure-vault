<?php

declare(strict_types=1);

namespace App\Infrastructure\ApiPlatform\State;

use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\Metadata\Put;
use ApiPlatform\State\ProcessorInterface;
use App\Application\Command\CreateVaultCommand;
use App\Application\Command\CreateVaultHandler;
use App\Domain\Exception\EntityNotFoundException;
use App\Domain\Repository\VaultRepositoryInterface;
use App\Infrastructure\ApiPlatform\Resource\VaultResource;
use App\Infrastructure\Security\SymfonyUserAdapter;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class VaultStateProcessor implements ProcessorInterface
{
    public function __construct(
        private CreateVaultHandler $createHandler,
        private VaultRepositoryInterface $vaultRepository,
        private Security $security,
    ) {}

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): mixed
    {
        $adapter = $this->security->getUser();
        if (!$adapter instanceof SymfonyUserAdapter) {
            throw new AccessDeniedHttpException();
        }

        $orgId = $adapter->getDomainUser()->getOrganization()->getId();

        if ($operation instanceof Delete) {
            $vault = $this->vaultRepository->findById((int) $uriVariables['id'])
                ?? throw new NotFoundHttpException();
            $this->vaultRepository->delete($vault);
            return null;
        }

        if ($operation instanceof Put) {
            $vault = $this->vaultRepository->findById((int) $uriVariables['id'])
                ?? throw new NotFoundHttpException();
            $vault->setName($data->name);
            $vault->setDescription($data->description);
            $this->vaultRepository->save($vault);
            return $data;
        }

        /** @var VaultResource $data */
        $vault = ($this->createHandler)(new CreateVaultCommand(
            name: $data->name,
            description: $data->description,
            organizationId: $orgId,
        ));

        $data->id             = $vault->getId();
        $data->organizationId = $orgId;
        $data->createdAt      = $vault->getCreatedAt();

        return $data;
    }
}
