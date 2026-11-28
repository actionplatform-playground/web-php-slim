<?php

declare(strict_types=1);

namespace Tests;

use App\Application;
use App\Database;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use Slim\App;
use Slim\Psr7\Factory\ServerRequestFactory;

final class ApiTest extends TestCase
{
    /**
     * @param App<ContainerInterface|null> $app
     * @return array{int, mixed}
     */
    private function call(App $app, string $method, string $uri, ?string $body = null): array
    {
        $request = (new ServerRequestFactory())->createServerRequest($method, $uri);

        if ($body !== null) {
            $request = $request->withHeader('Content-Type', 'application/json');
            $request->getBody()->write($body);
            $request->getBody()->rewind();
        }

        $response = $app->handle($request);

        return [$response->getStatusCode(), json_decode((string) $response->getBody(), true)];
    }

    /**
     * @return App<ContainerInterface|null>
     */
    private function app(): App
    {
        return Application::create(Database::connect(':memory:'));
    }

    public function testHealthReportsOkAndVersion(): void
    {
        [$status, $body] = $this->call($this->app(), 'GET', '/health');

        $this->assertSame(200, $status);
        $this->assertSame(['status' => 'ok', 'version' => Application::VERSION], $body);
    }

    public function testItemsStartEmpty(): void
    {
        [$status, $body] = $this->call($this->app(), 'GET', '/api/v1/items');

        $this->assertSame(200, $status);
        $this->assertSame([], $body);
    }

    public function testCreateThenGetAndList(): void
    {
        $app = $this->app();

        [$status, $created] = $this->call($app, 'POST', '/api/v1/items', '{"name":" first "}');
        $this->assertSame(201, $status);
        $this->assertSame(['id' => 1, 'name' => 'first'], $created);

        [$status, $fetched] = $this->call($app, 'GET', '/api/v1/items/1');
        $this->assertSame(200, $status);
        $this->assertSame($created, $fetched);

        [, $listed] = $this->call($app, 'GET', '/api/v1/items');
        $this->assertSame([$created], $listed);
    }

    public function testCreateRejectsBlankAndLongNames(): void
    {
        $app = $this->app();

        [$status, $body] = $this->call($app, 'POST', '/api/v1/items', '{"name":"  "}');
        $this->assertSame(422, $status);
        $this->assertSame(['error' => 'name is required'], $body);

        $long = '{"name":"' . str_repeat('a', 41) . '"}';
        [$status] = $this->call($app, 'POST', '/api/v1/items', $long);
        $this->assertSame(422, $status);
    }

    public function testCreateRejectsBadJson(): void
    {
        [$status] = $this->call($this->app(), 'POST', '/api/v1/items', 'nope');

        $this->assertSame(400, $status);
    }

    public function testUnknownItemIsNotFound(): void
    {
        $app = $this->app();

        [$status] = $this->call($app, 'GET', '/api/v1/items/42');
        $this->assertSame(404, $status);

        [$status, $body] = $this->call($app, 'GET', '/api/v1/items/abc');
        $this->assertSame(404, $status);
        $this->assertIsArray($body);
    }
}
