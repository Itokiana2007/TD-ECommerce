<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Models\CategorieModel;

$config = require __DIR__ . '/../app/config/config.php';

Flight::set('flight.views.path', $config['views_path']);

Flight::register('db', PDO::class, [$config['db_dsn']], function (PDO $pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

Flight::view()->set('categories', (new CategorieModel(Flight::db()))->findAll());

require __DIR__ . '/../app/config/routes.php';

Flight::start();

require __DIR__ . '/../vendor/autoload.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

// Connexion SQLite
Flight::register('db', 'PDO', [
    'sqlite:' . __DIR__ . '/../database/shop.sqlite'
], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
});

// Chargement des routes
require __DIR__ . '/../app/config/routes.php';

Flight::start();
