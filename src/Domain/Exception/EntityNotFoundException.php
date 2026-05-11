<?php

declare(strict_types=1);

namespace App\Domain\Exception;

final class EntityNotFoundException extends \RuntimeException
{
    public function __construct(string $entityType, int|string $id)
    {
        parent::__construct(sprintf('%s with id "%s" was not found.', $entityType, $id));
    }
}
