<?php

declare(strict_types=1);

use Symfony\Component\Dotenv\Dotenv;

require dirname(__DIR__) . '/vendor/autoload.php';

$projectDir = dirname(__DIR__);
$envFile = $projectDir . '/.env';
$testEnvFile = $projectDir . '/.env.test';

if (is_file($envFile)) {
    // Загружаем основную конфигурацию окружения, Dotenv сам подхватит *.local.php и соответствующие файлы по APP_ENV
    new Dotenv()->bootEnv($envFile);
} else {
    // Если общего .env нет, явно запускаем тестовое окружение и подгружаем .env.test, если он существует
    $_SERVER['APP_ENV'] = $_ENV['APP_ENV'] = 'test';
    $_SERVER['APP_DEBUG'] = $_ENV['APP_DEBUG'] = '0';

    if (is_file($testEnvFile)) {
        new Dotenv()->usePutenv(false)->loadEnv($testEnvFile, overrideExistingVars: true);
    }
}

if (!empty($_SERVER['APP_DEBUG'])) {
    umask(0o000);
}
