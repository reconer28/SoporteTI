<?php

namespace Tests;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    use DatabaseTransactions;

    public function createApplication()
    {
        if (is_file(dirname(__DIR__).'/bootstrap/cache/config.php')) {
            throw new RuntimeException('No se ejecutan pruebas con la configuración cacheada.');
        }

        return parent::createApplication();
    }

    protected function setUpTraits()
    {
        $rasgos = class_uses_recursive(static::class);
        foreach (['RefreshDatabase', 'LazilyRefreshDatabase', 'DatabaseMigrations', 'DatabaseTruncation'] as $nombre) {
            if (isset($rasgos['Illuminate\\Foundation\\Testing\\'.$nombre])) {
                throw new RuntimeException('La suite no permite reconstruir ni vaciar tablas.');
            }
        }

        // Se comprueba el destino antes de abrir la transacción de cada prueba.
        $conexion = $this->app['db']->connection();
        if (! $this->app->environment('testing')
            || $conexion->getDriverName() !== 'mysql'
            || ! in_array($conexion->getConfig('host'), ['127.0.0.1', 'localhost'], true)
            || (int) $conexion->getConfig('port') !== 3306
            || $conexion->getDatabaseName() !== 'soporte_tecnico'
            || $conexion->selectOne('SELECT DATABASE() AS nombre')->nombre !== 'soporte_tecnico') {
            throw new RuntimeException('Solo se permite la base local soporte_tecnico.');
        }

        $tablas = $conexion->select("SELECT ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME IN ('users', 'support_tickets')");
        if (count($tablas) !== 2) {
            throw new RuntimeException('Faltan las tablas existentes. No se ejecutarán migraciones.');
        }
        foreach ($tablas as $tabla) {
            if ($tabla->ENGINE !== 'InnoDB') {
                throw new RuntimeException('Las tablas deben permitir transacciones.');
            }
        }

        return parent::setUpTraits();
    }
}
