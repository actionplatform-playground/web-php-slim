<?php

declare(strict_types=1);

namespace App;

use App\Controllers\HealthController;
use App\Controllers\ItemController;
use App\Repositories\ItemRepository;
use App\Services\ItemService;
use PDO;
use Psr\Container\ContainerInterface;
use Slim\App;
use Slim\Factory\AppFactory;
use Slim\Handlers\ErrorHandler;
use Slim\Routing\RouteCollectorProxy;

final class Application
{
    public const VERSION = '0.0.0';

    /**
     * @return App<ContainerInterface|null>
     */
    public static function create(PDO $pdo): App
    {
        $items = new ItemController(new ItemService(new ItemRepository($pdo)));

        $app = AppFactory::create();
        $app->addBodyParsingMiddleware();
        $app->addRoutingMiddleware();
        $handler = $app->addErrorMiddleware(false, false, false)->getDefaultErrorHandler();

        if ($handler instanceof ErrorHandler) {
            $handler->forceContentType('application/json');
        }

        $app->get('/health', new HealthController());
        $app->group('/api/v1', function (RouteCollectorProxy $v1) use ($items): void {
            $v1->get('/items', [$items, 'list']);
            $v1->post('/items', [$items, 'create']);
            $v1->get('/items/{id:[0-9]+}', [$items, 'get']);
        });

        return $app;
    }
}
