<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Json;
use App\Services\InvalidItem;
use App\Services\ItemNotFound;
use App\Services\ItemService;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

final class ItemController
{
    public function __construct(private readonly ItemService $items)
    {
    }

    /**
     * @param array<string, string> $args
     */
    public function list(
        ServerRequestInterface $request,
        ResponseInterface $response,
        array $args
    ): ResponseInterface {
        return Json::write($response, $this->items->list());
    }

    /**
     * @param array<string, string> $args
     */
    public function create(
        ServerRequestInterface $request,
        ResponseInterface $response,
        array $args
    ): ResponseInterface {
        $body = $request->getParsedBody();

        if (!is_array($body)) {
            return Json::write($response, ['error' => 'invalid json body'], 400);
        }

        try {
            $name = $body['name'] ?? null;

            return Json::write($response, $this->items->create(is_string($name) ? $name : ''), 201);
        } catch (InvalidItem $e) {
            return Json::write($response, ['error' => $e->getMessage()], 422);
        }
    }

    /**
     * @param array<string, string> $args
     */
    public function get(
        ServerRequestInterface $request,
        ResponseInterface $response,
        array $args
    ): ResponseInterface {
        try {
            return Json::write($response, $this->items->get((int) $args['id']));
        } catch (ItemNotFound $e) {
            return Json::write($response, ['error' => $e->getMessage()], 404);
        }
    }
}
