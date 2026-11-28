<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Application;
use App\Json;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

final class HealthController
{
    public function __invoke(
        ServerRequestInterface $request,
        ResponseInterface $response
    ): ResponseInterface {
        return Json::write($response, ['status' => 'ok', 'version' => Application::VERSION]);
    }
}
