<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Entity;

use App\Domain\Entity\Organization;
use App\Domain\Entity\Secret;
use App\Domain\Entity\User;
use App\Domain\Entity\Vault;
use App\Domain\Event\SecretCreatedEvent;
use App\Domain\Event\SecretDeletedEvent;
use App\Domain\Event\SecretReadEvent;
use App\Domain\Event\SecretUpdatedEvent;
use PHPUnit\Framework\TestCase;

final class SecretTest extends TestCase
{
    private Organization $org;
    private User $user;
    private Vault $vault;

    protected function setUp(): void
    {
        $this->org   = new Organization('Acme Corp');
        $this->user  = new User('alice@acme.com', $this->org);
        $this->vault = new Vault('Production', $this->org);
    }

    public function test_create_records_secret_created_event(): void
    {
        $secret = Secret::create('DB Password', 'enc', 'nonce', $this->vault, $this->org, $this->user);

        $events = $secret->pullDomainEvents();

        $this->assertCount(1, $events);
        $this->assertInstanceOf(SecretCreatedEvent::class, $events[0]);
        $this->assertSame('DB Password', $events[0]->label);
    }

    public function test_pull_domain_events_clears_the_list(): void
    {
        $secret = Secret::create('API Key', 'enc', 'nonce', $this->vault, $this->org, $this->user);

        $secret->pullDomainEvents(); // premier pull — consomme
        $events = $secret->pullDomainEvents(); // deuxième pull — doit être vide

        $this->assertEmpty($events);
    }

    public function test_mark_as_read_records_secret_read_event(): void
    {
        $secret = Secret::create('API Key', 'enc', 'nonce', $this->vault, $this->org, $this->user);
        $secret->pullDomainEvents(); // vide l'event de création

        $secret->markAsRead(42);

        $events = $secret->pullDomainEvents();
        $this->assertCount(1, $events);
        $this->assertInstanceOf(SecretReadEvent::class, $events[0]);
        $this->assertSame(42, $events[0]->readById);
    }

    public function test_update_records_secret_updated_event_and_refreshes_updated_at(): void
    {
        $secret = Secret::create('Token', 'enc', 'nonce', $this->vault, $this->org, $this->user);
        $before = $secret->getUpdatedAt();
        $secret->pullDomainEvents();

        // S'assurer qu'au moins 1 µs s'écoule
        usleep(1000);
        $secret->update(7);

        $events = $secret->pullDomainEvents();
        $this->assertCount(1, $events);
        $this->assertInstanceOf(SecretUpdatedEvent::class, $events[0]);
        $this->assertSame(7, $events[0]->updatedById);
        $this->assertGreaterThan($before, $secret->getUpdatedAt());
    }

    public function test_mark_for_deletion_records_secret_deleted_event(): void
    {
        $secret = Secret::create('Old Key', 'enc', 'nonce', $this->vault, $this->org, $this->user);
        $secret->pullDomainEvents();

        $secret->markForDeletion(99);

        $events = $secret->pullDomainEvents();
        $this->assertCount(1, $events);
        $this->assertInstanceOf(SecretDeletedEvent::class, $events[0]);
        $this->assertSame(99, $events[0]->deletedById);
    }
}
