<?php

declare(strict_types=1);

namespace App\Tests\Unit\Infrastructure\Security;

use App\Domain\Entity\Organization;
use App\Domain\Entity\Secret;
use App\Domain\Entity\User;
use App\Domain\Entity\Vault;
use App\Infrastructure\Security\SymfonyAuthorizationChecker;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface as SymfonyChecker;

final class SymfonyAuthorizationCheckerTest extends TestCase
{
    private SymfonyAuthorizationChecker $checker;
    private Organization $org;
    private Organization $otherOrg;
    private Vault $vault;

    protected function setUp(): void
    {
        $symfonyChecker = $this->createMock(SymfonyChecker::class);
        $this->checker  = new SymfonyAuthorizationChecker($symfonyChecker);

        $this->org      = new Organization('Acme Corp');
        $this->otherOrg = new Organization('BetaCorp');
        $this->setId($this->org, 1);
        $this->setId($this->otherOrg, 2);
        $this->vault = new Vault('Production', $this->org);
    }

    private function setId(object $entity, int $id): void
    {
        $prop = new \ReflectionProperty($entity, 'id');
        $prop->setValue($entity, $id);
    }

    public function test_member_of_same_org_can_access_vault(): void
    {
        $user = new User('alice@acme.com', $this->org);

        $this->assertTrue($this->checker->canAccessVault($user, $this->vault));
    }

    public function test_user_of_different_org_cannot_access_vault(): void
    {
        $user = new User('eve@beta.com', $this->otherOrg);

        $this->assertFalse($this->checker->canAccessVault($user, $this->vault));
    }

    public function test_only_admin_can_delete_vault(): void
    {
        $admin  = (new User('admin@acme.com', $this->org))->setRoles([User::ROLE_ADMIN]);
        $member = new User('alice@acme.com', $this->org);

        $this->assertTrue($this->checker->canDeleteVault($admin, $this->vault));
        $this->assertFalse($this->checker->canDeleteVault($member, $this->vault));
    }

    public function test_owner_can_edit_their_secret(): void
    {
        $owner = new User('alice@acme.com', $this->org);
        $secret = Secret::create('DB Pass', 'enc', 'nonce', $this->vault, $this->org, $owner);

        $this->assertTrue($this->checker->canEditSecret($owner, $secret));
    }

    public function test_non_owner_member_cannot_edit_secret(): void
    {
        $owner = new User('alice@acme.com', $this->org);
        $other = new User('bob@acme.com', $this->org);
        $this->setId($owner, 10);
        $this->setId($other, 11);
        $secret = Secret::create('DB Pass', 'enc', 'nonce', $this->vault, $this->org, $owner);

        $this->assertFalse($this->checker->canEditSecret($other, $secret));
    }

    public function test_admin_can_edit_any_secret_in_org(): void
    {
        $owner = new User('alice@acme.com', $this->org);
        $admin = (new User('admin@acme.com', $this->org))->setRoles([User::ROLE_ADMIN]);
        $secret = Secret::create('DB Pass', 'enc', 'nonce', $this->vault, $this->org, $owner);

        $this->assertTrue($this->checker->canEditSecret($admin, $secret));
    }

    public function test_admin_of_other_org_cannot_edit_secret(): void
    {
        $owner      = new User('alice@acme.com', $this->org);
        $otherAdmin = (new User('admin@beta.com', $this->otherOrg))->setRoles([User::ROLE_ADMIN]);
        $secret = Secret::create('DB Pass', 'enc', 'nonce', $this->vault, $this->org, $owner);

        $this->assertFalse($this->checker->canEditSecret($otherAdmin, $secret));
    }
}
