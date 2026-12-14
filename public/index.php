<?php
require __DIR__ . '/../vendor/autoload.php';
require_once "config/data.php";

echo "Connexion à la base de données réussie !";

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::route('/', function () {
    Flight::render('accueil', ['titre' => 'Bienvenue']);
});

Flight::start();

