<?php

declare(strict_types=1);

namespace App\Infrastructure\ApiPlatform\State;

use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\Metadata\Put;
use ApiPlatform\State\ProcessorInterface;
use App\Application\Command\CreateSecretCommand;
use App\Application\Command\CreateSecretHandler;
use App\Application\Command\DeleteSecretCommand;
use App\Application\Command\DeleteSecretHandler;
use App\Application\Command\UpdateSecretCommand;
use App\Application\Command\UpdateSecretHandler;
use App\Infrastructure\ApiPlatform\Resource\SecretResource;
use App\Infrastructure\Security\SymfonyUserAdapter;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

final class SecretStateProcessor implements ProcessorInterface
{
    public function __construct(
        private CreateSecretHandler $createHandler,
        private UpdateSecretHandler $updateHandler,
        private DeleteSecretHandler $deleteHandler,
        private Security $security,
    ) {}

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): mixed
    {
        $adapter = $this->security->getUser();
        if (!$adapter instanceof SymfonyUserAdapter) {
            throw new AccessDeniedHttpException();
        }

        $userId = $adapter->getDomainUser()->getId();

        if ($operation instanceof Delete) {
            ($this->deleteHandler)(new DeleteSecretCommand(
                secretId: (int) $uriVariables['id'],
                performedByUserId: $userId,
            ));
            return null;
        }

        if ($operation instanceof Put) {
            /** @var SecretResource $data */
            ($this->updateHandler)(new UpdateSecretCommand(
                secretId: (int) $uriVariables['id'],
                label: $data->label,
                username: $data->username,
                value: $data->value,
                url: $data->url,
                notes: $data->notes,
                performedByUserId: $userId,
            ));
            return $data;
        }

        /** @var SecretResource $data */
        $secret = ($this->createHandler)(new CreateSecretCommand(
            label: $data->label,
            username: $data->username,
            value: $data->value,
            url: $data->url,
            notes: $data->notes,
            vaultId: $data->vaultId,
            performedByUserId: $userId,
        ));

        $data->id          = $secret->getId();
        $data->createdAt   = $secret->getCreatedAt();
        $data->updatedAt   = $secret->getUpdatedAt();
        $data->createdById = $userId;

        return $data;
    }
}
