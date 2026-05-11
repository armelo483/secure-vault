<?php

declare(strict_types=1);

namespace App\Domain\Exception;

final class OrganizationMismatchException extends \RuntimeException
{
    public function __construct()
    {
        parent::__construct('Resource does not belong to the user\'s organization.');
    }
}
