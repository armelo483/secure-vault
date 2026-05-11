<?php

declare(strict_types=1);

namespace App\Infrastructure\ApiPlatform\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\Query\GetSecretHandler;
use App\Application\Query\GetSecretQuery;
use App\Application\Query\ListSecretsHandler;
use App\Application\Query\ListSecretsQuery;
use App\Infrastructure\ApiPlatform\Resource\SecretResource;
use App\Infrastructure\Security\SymfonyUserAdapter;
use Symfony\Bundle\SecurityBundle\Security;

final class SecretStateProvider implements ProviderInterface
{
    public function __construct(
        private GetSecretHandler $getHandler,
        private ListSecretsHandler $listHandler,
        private Security $security,
    ) {}

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): object|array|null
    {
        $adapter = $this->security->getUser();
        if (!$adapter instanceof SymfonyUserAdapter) {
            return null;
        }

        if (isset($uriVariables['id'])) {
            $secret = ($this->getHandler)(new GetSecretQuery((int) $uriVariables['id']));
            return $secret !== null ? $this->toResource($secret) : null;
        }

        $vaultId = isset($context['filters']['vaultId']) ? (int) $context['filters']['vaultId'] : null;
        $page    = isset($context['filters']['page'])    ? (int) $context['filters']['page']    : 1;
        $limit   = isset($context['filters']['limit'])   ? (int) $context['filters']['limit']   : 20;

        $secrets = ($this->listHandler)(new ListSecretsQuery($vaultId, $page, $limit));

        return array_map($this->toResource(...), $secrets);
    }

    private function toResource(\App\Domain\Entity\Secret $secret): SecretResource
    {
        $r = new SecretResource();
        $r->id             = $secret->getId();
        $r->label          = $secret->getLabel();
        $r->username       = $secret->getUsername();
        $r->value          = $secret->getValue() ?? '';
        $r->url            = $secret->getUrl();
        $r->notes          = $secret->getNotes();
        $r->vaultId        = $secret->getVault()->getId();
        $r->organizationId = $secret->getOrganization()->getId();
        $r->createdById    = $secret->getCreatedBy()->getId();
        $r->createdAt      = $secret->getCreatedAt();
        $r->updatedAt      = $secret->getUpdatedAt();
        return $r;
    }
}
