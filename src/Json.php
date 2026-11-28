<?php

declare(strict_types=1);

namespace App;

use Psr\Http\Message\ResponseInterface;

final class Json
{
    public static function write(
        ResponseInterface $response,
        mixed $data,
        int $status = 200
    ): ResponseInterface {
        $response->getBody()->write(json_encode($data, JSON_THROW_ON_ERROR));

        return $response->withHeader('Content-Type', 'application/json')->withStatus($status);
    }
}
