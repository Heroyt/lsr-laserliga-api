<?php

declare(strict_types=1);

namespace Lsr\LaserLiga\Tests;

use Lsr\LaserLiga\DataObjects\LigaPlayer\LigaPlayerConnection;
use Lsr\LaserLiga\DataObjects\LigaPlayer\LigaPlayerData;
use Lsr\LaserLiga\Enums\ConnectionType;
use PHPUnit\Framework\TestCase;

final class LigaPlayerDataTest extends TestCase
{
    public function test_removal_uses_identity_and_removes_only_one_occurrence(): void {
        $connection = new LigaPlayerConnection();
        $connection->type = ConnectionType::RFID;
        $connection->identifier = 'card-123';
        $equivalentConnection = clone $connection;
        $player = new LigaPlayerData();
        $player->addConnection($equivalentConnection);
        $player->addConnection($connection);
        $player->addConnection($connection);

        $player->removeConnection($connection);

        self::assertSame([$equivalentConnection, $connection], array_values($player->connections));

        $player->removeConnection(clone $connection);

        self::assertSame([$equivalentConnection, $connection], array_values($player->connections));
    }
}
