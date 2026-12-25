<?php

namespace Tests\Concerns;

/** Migrasi RayStore memakai SQL khusus MySQL, jadi uji FAFGEN berjalan di database MySQL tersendiri. */
trait UsesMysql
{
    public function createApplication()
    {
        $app = parent::createApplication();
        $app['config']->set(['database.default' => 'mysql', 'database.connections.mysql.database' => 'fafra_test', 'database.connections.mysql.url' => null, 'fafra.enabled' => true]);

        return $app;
    }
}
