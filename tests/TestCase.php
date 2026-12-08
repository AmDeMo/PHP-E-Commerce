<?php

declare(strict_types=1);

namespace Tests;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use PDO;

abstract class TestCase extends BaseTestCase
{
    private static bool $testDatabaseChecked = false;

    public function createApplication(): Application
    {
        $app = require Application::inferBasePath().'/bootstrap/app.php';
        $app->make(Kernel::class)->bootstrap();

        if (! self::$testDatabaseChecked && config('database.default') === 'mysql') {
            self::$testDatabaseChecked = true;
            $db = (string) config('database.connections.mysql.database');
            if ($db === 'e_commerce_test') {
                $host = (string) config('database.connections.mysql.host', '127.0.0.1');
                $port = (string) config('database.connections.mysql.port', '3306');
                $user = (string) config('database.connections.mysql.username', 'root');
                $pass = (string) config('database.connections.mysql.password', '');
                $pdo = new PDO("mysql:host={$host};port={$port}", $user, $pass);
                $pdo->exec('CREATE DATABASE IF NOT EXISTS `e_commerce_test`');
            }
        }

        return $app;
    }
}
