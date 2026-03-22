<?php

require_once __DIR__.'/repository/classe/insertLiens.classe.php';
require_once __DIR__.'/repository/classe/SelectLiens.classe.php';
require_once __DIR__.'/repository/classe/SelectUtilisateur.classe.php';



function insererLiensChoisi(string $nom,string $nomLien)
{

    $insert = new InsertLiensChoisi($nom, $nomLien);
    $insert->insert();
}


function lireLiensUtilisateur($nom)
{  
    $selectUtilisateur = new SelectUtilisateur($nom);
    $idUtilisateur= $selectUtilisateur->select()->getId();
    $selectLiens = new SelectLien();
    
    return $selectLiens->selectMultiple($idUtilisateur);

}
