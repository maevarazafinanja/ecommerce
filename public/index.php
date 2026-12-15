<?php

require __DIR__ . '/../vendor/autoload.php';

Flight::register('db', 'PDO', [
    'sqlite:' . __DIR__ . '/../data/shop.db'
], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

Flight::set('flight.views.path', __DIR__ . '/../app/views');

function page($vue, $donnees = [])
{
    require_once __DIR__ . '/../app/models/categorie.php';

    $categories = liste_categories();

    Flight::render('partials/header', [
        'categories' => $categories
    ], 'header');

    Flight::render('partials/footer', [], 'footer');

    Flight::render($vue, $donnees, 'contenu');

    Flight::render('layout', [
        'titre' => $donnees['titre'] ?? 'E-commerce'
    ]);
}

Flight::route('/', function () {
    page('home', ['titre' => 'Accueil']);
});

Flight::start();