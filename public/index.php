<?php
require __DIR__ . '/../vendor/autoload.php';
Flight::path(__DIR__ .'/../');

use App\Models\CategorieModel;

$config = require __DIR__ . '/../app/config/config.php';
Flight::set('flight.debug', true);
Flight::set('flight.views.path', $config['views_path']);

Flight::register('db', PDO::class, [$config['db_dsn']], function (PDO $pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

Flight::view()->set('categories', (new CategorieModel(Flight::db()))->findAll());

require __DIR__ . '/../app/config/routes.php';

Flight::start();
