<?php


require_once __DIR__.'/repository/classe/insertLiens.classe.php';
require_once __DIR__.'/repository/classe/SelectLiens.classe.php';
require_once __DIR__.'/repository/classe/SelectUtilisateur.classe.php';




if (!empty($_GET['nomUtilisateur']) and !empty($_GET['nomLien']))
{
    $nomUtilisateur = filter_input(INPUT_GET,"nomUtilisateur", FILTER_DEFAULT);
    $nomLien = filter_input(INPUT_GET,"nomLien",FILTER_DEFAULT); 
    
    try
    {
        $selectUtilisateur = new SelectUtilisateur($nomUtilisateur);

        $idUtilisateur = $selectUtilisateur->ObtenirIdUtilisateur( $nomUtilisateur);
    
        $selectLien = new SelectLien();
    
        $idLien = $selectLien->ObtenirIdLien($nomLien);

    
        $suppressionLien = new InsertLiensChoisi($nomUtilisateur, $nomLien);
    
        $suppressionLien->SupprimerLiensBibliotheque( $idLien,$idUtilisateur);
    }
    catch (Exception $e) 
    {
        error_log("Exception pdo: ".$e->getMessage());
    }

}






