<?php

declare(strict_types=1);

namespace App\Infrastructure\ApiPlatform\Resource;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use App\Infrastructure\ApiPlatform\State\VaultStateProcessor;
use App\Infrastructure\ApiPlatform\State\VaultStateProvider;
use Symfony\Component\Validator\Constraints as Assert;

#[ApiResource(
    shortName: 'Vault',
    operations: [
        new GetCollection(provider: VaultStateProvider::class),
        new Get(provider: VaultStateProvider::class),
        new Post(processor: VaultStateProcessor::class),
        new Put(processor: VaultStateProcessor::class),
        new Delete(processor: VaultStateProcessor::class),
    ],
)]
final class VaultResource
{
    public ?int $id = null;

    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    public string $name = '';

    public ?string $description = null;

    public ?int $organizationId = null;

    public ?\DateTimeImmutable $createdAt = null;
}
