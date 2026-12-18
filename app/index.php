<?php

require_once 'inc/page.inc.php';

const Allumettes = 21;

function afficherAllumettes($nombre) : string {
    $affichage = " ";
    ()
}



$page = (new HTMLPage('Le jeu des allumettes'))
    ->setupBootstrap()
    ->setContent(afficherAllumettes(Allumettes))
    ->setupNavigationTransition();

echo $page->render();