<?php
//7)	Le fichier index.php sert de point d’entrée. Il va donc exécuter le code comme suit :
//- Créer un objet controllerHome en lui forunissant un ModelPlayer et un ViewHome
//- Lancer registerPlayer()
//- Lancer displayPlayers()
//- Lancer render()


// 1. Inclusion des fichiers dans l'ordre des dépendances (classes parents avant classes enfants)
require_once __DIR__ . '/env.php';
require_once __DIR__ . '/utils/utils.php';
require_once __DIR__ . '/Model/Model.php';
require_once __DIR__ . '/Model/ModelPlayer.php';
require_once __DIR__ . '/View/View.php';
require_once __DIR__ . '/View/ViewHome.php';
require_once __DIR__ . '/Controller/Controller.php';
require_once __DIR__ . '/Controller/ControllerHome.php';


// 2. Instanciation de ControllerHome avec un ModelPlayer et une ViewHome
$controllerHome = new ControllerHome(new ModelPlayer(), new ViewHome());

// 3. Exécution des méthodes dans l'ordre demandé (avec chaînage)
$controllerHome->registerPlayer()
    ->displayPlayers()
    ->render();
