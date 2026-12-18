<?php

require_once 'inc/page.inc.php';

const Allumettes = 21;

function afficherAllumettes(int $nombres) : string {
    $affichage = " ";
    for($i = 1; $i <= $nombres; $i++) {
        $affichage .= " --$i--";
    }
    return $affichage;
}





$affichage = afficherAllumettes(Allumettes);

$page = (new HTMLPage('Le jeu des allumettes'))
    ->setupBootstrap()
    ->setContent($html)
    ->setupNavigationTransition()
    ->render();
echo $page->render();
$html = <<<HTML

<h1>"le jeu des allumettes"</h1>
$affichage
<form method="post">
    <label for="allumettes">Nombre d'allumettes à retirer :</label>
    <input type="number" id="allumettes" name="allumettes" min="1" max="4">
    <button type="submit">Retirer</button>
</form>
 
HTML;

