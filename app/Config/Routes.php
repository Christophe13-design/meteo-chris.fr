<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
   
   $routes->get('/', 'HomeController::index');
   $routes->get('nos-services', 'ServicesController::index');
   $routes->get('meteo-ville', 'MeteoController::meteoVille');
   
   $routes->get('get-meteo-ville', 'MeteoController::getMeteoVille');

  $routes->get('meteo-france', 'MeteoController::meteoFrance');
  $routes->get('outils-meteo', 'MeteoController::outilsMeteo');

  // Routes pour les outils météo
  $routes->get('meteo/outilsMeteo', 'MeteoController::outilsMeteo');
  $routes->post('meteo/ajouterOutil', 'MeteoController::ajouterOutil');
  $routes->get('meteo/supprimerOutil/(:num)', 'MeteoController::supprimerOutil/$1');
  $routes->post('acheter/(:num)', 'MeteoController::acheter/$1');

  // Modifier un outils 
  $routes->get('meteo/modifierOutil/(:num)', 'MeteoController::modifierOutil/$1');
  $routes->post('meteo/modifierOutil/(:num)', 'MeteoController::validerModificationOutil/$1');




  // Routes connexion-inscription-deconnexion
      $routes->add('inscription', 'UserController::inscription');
      $routes->add('connexion', 'UserController::connexion');
      $routes->get('deconnexion', 'UserController::deconnexion');


      $routes->add('mon-profil', 'UserController::profil');

    // Panier 
        $routes->post('panier/ajouter/(:num)', 'PanierController::ajouter/$1');
        $routes->get('panier', 'PanierController::voir');
        $routes->get('panier/supprimer/(:num)', 'PanierController::supprimer/$1');
        $routes->post('panier/valider', 'PanierController::validerCommande');


  // Routes pour les outils
      $routes->get('meteo/ajouterOutil', 'MeteoController::formulaireAjout');
      $routes->post('meteo/ajouterOutil', 'MeteoController::ajouterOutil');

    // Mon profil
        $routes->get('profil', 'UserController::monProfil');


     
     
