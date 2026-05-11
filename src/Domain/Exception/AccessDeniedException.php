<?php

declare(strict_types=1);

namespace App\Domain\Exception;

final class AccessDeniedException extends \RuntimeException
{
    public function __construct(string $message = 'Access denied.')
    {
        parent::__construct($message);
    }
}
