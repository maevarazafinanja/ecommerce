<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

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

Flight::route('/categorie/@id', function ($id) {

    require_once __DIR__ . '/../app/models/produit.php';

    $produits = produits_par_categorie($id);

    page('produits', [
        'titre' => 'Nos produits',
        'produits' => $produits
    ]);

});

Flight::route('/produit/@id:[0-9]+', function ($id) {

    require_once __DIR__ . '/../app/models/produit.php';

    $produit = fiche_produit($id);

    if (!$produit) {
        Flight::notFound();
        return;
    }

    page('fiche', [
        'titre' => $produit['nom'],
        'produit' => $produit
    ]);
});

Flight::start();