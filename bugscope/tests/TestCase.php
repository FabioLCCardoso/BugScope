<?php

namespace Tests;

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /** Impede RefreshDatabase de apagar o banco de desenvolvimento. */
    public function createApplication(): Application
    {
        $app = parent::createApplication();
        $connection = config('database.default');
        $config = config('database.connections.'.$connection);
        $safe = match ($connection) {
            'sqlite' => $config['database'] === ':memory:',
            'pgsql' => $config['database'] === 'bugscope_test',
            default => false,
        };
        if (! $app->environment('testing') || ! $safe || ! empty($config['url'])) {
            throw new \LogicException('Testes exigem SQLite em memória ou o banco isolado bugscope_test, sem DB_URL.');
        }

        return $app;
    }
}
