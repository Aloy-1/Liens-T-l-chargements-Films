<?php

$erreurCompteExistant = "***Le nom ou le courriel entré existe déjà ***";
$erreurCourriel = "Le courriel entré n'est pas correct";


require_once __DIR__."/repository/classe/InsertUtilisateur.classe.php"; 
require_once __DIR__."/repository/classe/SelectUtilisateur.classe.php";


    if(!empty($_POST['courriel']) and !empty($_POST['mdp']) and !empty($_POST['nom']))
    {
        $nom = filter_input(INPUT_POST,"nom",FILTER_DEFAULT);
    
        $mdp = filter_input(INPUT_POST,"mdp",FILTER_DEFAULT);

        $courriel = filter_input(INPUT_POST,"courriel",FILTER_VALIDATE_EMAIL);

  
  
        $selectUtilisateur = new SelectUtilisateur($nom); 
        
        if($nom and $mdp and $courriel)
        {
            if(!($selectUtilisateur->verifierExistenceUtilisateur($nom)) and !($selectUtilisateur->verifierExistenceCourriel($courriel)))
            {
                $insertUtilisateur = new InsertUtilisateur($nom, $courriel, $mdp);
                $insertUtilisateur->insert();
                header("Location: login.php"); 
                 
            }
            else
            {
                error_log("[".date("d/m/o H:i:s e",time())."] Authentification anormal - mail ou nom déjà existant: Client ".$_SERVER['REMOTE_ADDR']."\n\r");
                header("Location: formulaireCreationCompte.php?erreur=${erreurCompteExistant}");
            }
        }
        else
        {
     
            error_log("[".date("d/m/o H:i:s e",time())."] Authentification anormal - mail pas correct: Client ".$_SERVER['REMOTE_ADDR']."\n\r");
            header("Location: formulaireCreationCompte.php?erreur=${erreurCourriel}");
        }



    }
    else
    {
        error_log("[".date("d/m/o H:i:s e",time())."] Authentification anormal - mail , nom ou mdp absent: Client ".$_SERVER['REMOTE_ADDR']."\n\r");
        header("Location: index.php");
    }

?>


