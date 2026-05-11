<?php

declare(strict_types=1);

namespace App\Infrastructure\ApiPlatform\Resource;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use App\Infrastructure\ApiPlatform\State\SecretStateProcessor;
use App\Infrastructure\ApiPlatform\State\SecretStateProvider;
use DateTimeImmutable;
use Symfony\Component\Validator\Constraints as Assert;

#[ApiResource(
    shortName: 'Secret',
    operations: [
        new GetCollection(provider: SecretStateProvider::class),
        new Get(provider: SecretStateProvider::class),
        new Post(processor: SecretStateProcessor::class),
        new Put(processor: SecretStateProcessor::class),
        new Delete(processor: SecretStateProcessor::class),
    ],
)]
final class SecretResource
{
    public ?int $id = null;

    #[Assert\NotBlank]
    public string $label = '';

    public ?string $username = null;

    #[Assert\NotBlank]
    public string $value = '';

    public ?string $url = null;

    public ?string $notes = null;

    public ?int $vaultId = null;

    public ?int $organizationId = null;

    public ?int $createdById = null;

    public ?DateTimeImmutable $createdAt = null;

    public ?DateTimeImmutable $updatedAt = null;
}
