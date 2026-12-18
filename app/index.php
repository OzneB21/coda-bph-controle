<?php

require_once 'inc/page.inc.php';

const Allumettes = 21;

function afficherAllumettes(int $nombres) : string {
    $affichage = " ";
    for($i = 1; $i <=Allumettes; $i++) {
        $affichage .= " --$1--";
    }
    return $affichage;
}



$page = (new HTMLPage('Le jeu des allumettes'))
    ->setupBootstrap()
    ->setContent(afficherAllumettes($affichage))
    ->setupNavigationTransition()
    ->render();
echo $page->render();


$html = <<<HTML
<h1>"le jeu des allumettes"</h1>
$affichage;
HTML;