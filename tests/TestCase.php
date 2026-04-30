<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    private static ?string $compiledViewPath = null;

    public function createApplication(): Application
    {
        self::$compiledViewPath ??= Application::inferBasePath().DIRECTORY_SEPARATOR.'storage'.DIRECTORY_SEPARATOR.'framework'.DIRECTORY_SEPARATOR.'testing'.DIRECTORY_SEPARATOR.'views-'.bin2hex(random_bytes(5));

        if (! is_dir(self::$compiledViewPath)) {
            mkdir(self::$compiledViewPath, 0777, true);
        }

        putenv('VIEW_COMPILED_PATH='.self::$compiledViewPath);
        $_ENV['VIEW_COMPILED_PATH'] = self::$compiledViewPath;
        $_SERVER['VIEW_COMPILED_PATH'] = self::$compiledViewPath;

        $app = require Application::inferBasePath().'/bootstrap/app.php';
        $app->make(Kernel::class)->bootstrap();
        $app['config']->set('view.compiled', self::$compiledViewPath);

        return $app;
    }
}
