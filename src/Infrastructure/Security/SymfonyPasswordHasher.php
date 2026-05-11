<?php

declare(strict_types=1);

namespace App\Infrastructure\Security;

use App\Domain\Service\PasswordHasherInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class SymfonyPasswordHasher implements PasswordHasherInterface
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher,
    ) {}

    public function hash(string $plainPassword): string
    {
        // SymfonyUserAdapter implements PasswordAuthenticatedUserInterface
        $fakeUser = new SymfonyUserAdapter(
            new \App\Domain\Entity\User('', new \App\Domain\Entity\Organization(''))
        );

        return $this->passwordHasher->hashPassword($fakeUser, $plainPassword);
    }
}
