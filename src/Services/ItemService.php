<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\ItemRepository;

final class ItemService
{
    private const MAX_NAME = 40;

    public function __construct(private readonly ItemRepository $repository)
    {
    }

    /**
     * @return list<array{id: int, name: string}>
     */
    public function list(): array
    {
        return $this->repository->all();
    }

    /**
     * @return array{id: int, name: string}
     */
    public function get(int $id): array
    {
        return $this->repository->find($id) ?? throw new ItemNotFound("item $id not found");
    }

    /**
     * @return array{id: int, name: string}
     */
    public function create(string $name): array
    {
        $name = trim($name);

        if ($name === '') {
            throw new InvalidItem('name is required');
        }

        if (mb_strlen($name) > self::MAX_NAME) {
            throw new InvalidItem('name is longer than ' . self::MAX_NAME . ' characters');
        }

        return $this->repository->insert($name);
    }
}
