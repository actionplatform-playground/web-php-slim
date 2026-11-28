<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class ItemRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    /**
     * @return list<array{id: int, name: string}>
     */
    public function all(): array
    {
        $rows = $this->pdo->query('SELECT id, name FROM items ORDER BY id');

        if ($rows === false) {
            return [];
        }

        return array_values(array_map($this->hydrate(...), $rows->fetchAll()));
    }

    /**
     * @return array{id: int, name: string}|null
     */
    public function find(int $id): ?array
    {
        $statement = $this->pdo->prepare('SELECT id, name FROM items WHERE id = :id');
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();

        return is_array($row) ? $this->hydrate($row) : null;
    }

    /**
     * @return array{id: int, name: string}
     */
    public function insert(string $name): array
    {
        $statement = $this->pdo->prepare('INSERT INTO items (name) VALUES (:name)');
        $statement->execute(['name' => $name]);

        return ['id' => (int) $this->pdo->lastInsertId(), 'name' => $name];
    }

    /**
     * @param array<mixed> $row
     * @return array{id: int, name: string}
     */
    private function hydrate(array $row): array
    {
        return ['id' => (int) $row['id'], 'name' => (string) $row['name']];
    }
}
