<?php

declare(strict_types=1);

// Stores demo sessions in PostgreSQL, because files on a free Render
// instance are lost whenever it restarts or spins down.
// Only a hash of the session ID is stored. A session expires a fixed time
// after it is created, and deleting it also deletes its tasks (cascade).

final class DemoSessionHandler implements
    SessionHandlerInterface,
    SessionUpdateTimestampHandlerInterface
{
    public function __construct(private PDO $pdo) {}

    public static function key(string $id): string {
        return hash('sha256', $id);
    }

    public function open(string $path, string $name): bool {
        return true;
    }

    public function close(): bool {
        return true;
    }

    public function validateId(string $id): bool {
        $stmt = $this->pdo->prepare(
            'SELECT 1 FROM demo_sessions WHERE id = ? AND expires_at > now()'
        );
        $stmt->execute([self::key($id)]);

        return $stmt->fetchColumn() !== false;
    }

    public function read(string $id): string {
        $stmt = $this->pdo->prepare(
            'SELECT data FROM demo_sessions WHERE id = ? AND expires_at > now()'
        );
        $stmt->execute([self::key($id)]);

        return (string) $stmt->fetchColumn();
    }

    public function write(string $id, string $data): bool {
        $stmt = $this->pdo->prepare(
            'INSERT INTO demo_sessions (id, data, expires_at)
             VALUES (?, ?, now() + ? * INTERVAL \'1 second\')
             ON CONFLICT (id) DO UPDATE SET data = EXCLUDED.data'
        );

        return $stmt->execute([self::key($id), $data, DEMO_LIFETIME_SECONDS]);
    }

    public function updateTimestamp(string $id, string $data): bool {
        return true; // Fixed lifetime: activity does not extend a session.
    }

    public function destroy(string $id): bool {
        return $this->pdo
            ->prepare('DELETE FROM demo_sessions WHERE id = ?')
            ->execute([self::key($id)]);
    }

    public function gc(int $max_lifetime): int|false {
        return $this->pdo->exec(
            'DELETE FROM demo_sessions WHERE expires_at <= now()'
        );
    }

    public function isFull(): bool {
        $count = $this->pdo->query('SELECT COUNT(*) FROM demo_sessions');

        return (int) $count->fetchColumn() >= DEMO_MAX_SESSIONS;
    }
}
