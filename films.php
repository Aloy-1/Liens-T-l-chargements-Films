<?php
include_once __DIR__.'/html/elementHTMLAffichageLiensTrouver.include.php';

require_once __DIR__."/controller/SessionFinale.controller.php";
    
$session = new SessionFinale();
session_start();
$session->validerSession();
$nom = $_SESSION['nom'];


try {
    if(!empty($_POST['cbx']) and !empty($_POST['btnradio']))
    {
        $genre = filter_var_array($_POST['cbx'], FILTER_SANITIZE_STRING);
    
        $langue = filter_input(INPUT_POST,"btnradio",FILTER_DEFAULT);

        $langue = (int)$langue;
    
        if(!empty($_POST['titre']))
        {
            $titreEntrer = filter_var($_POST['titre'], FILTER_SANITIZE_STRING);
        }
        else{ $titreEntrer =  "";}
    }
    else{
        header("Location: filmsChoix.php");
    }
} catch (Exception $e) {
    header("Location: deconnexion.php");
}
               
?>  

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script src="./scripts/scripts.js"></script>
    <link rel="stylesheet" href="./css/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liens Films</title>
</head>
<body>
    <header>
        <div class="entête">
            <?echo
                "
                <p><strong>Bienvenue ".$nom." </strong></p>
                ";
            ?>
            <div>
                <a href="deconnexion.php"><button><strong>Déconnexion</strong></button></a>
            </div>
            
        </div>

        <nav>
            <a href="index.php">Accueil</a>
            <a href="filmsChoix.php">Films</a> 
            <a href="bibliothèque.php">Bibliothèque</a> 
                
        </nav>
    </header>
    <main>
    <h1>Sélectionner les liens à ajouter à votre bibliothèque</h1>
    <div class="form-containerParent">
    <?php

        echo'
            <h2> Résultats de la recherche</h2>

            <form action="bibliothèque.php" onsubmit="return validationLienChoisi();" method="post">
            ';

            foreach ($genre as $value)
            {           
                parcoursTableauLiensFilms((int)$value, $langue, $titreEntrer);
            }
            
                         
                 echo '<input type="submit" value="Ajouter à ma bibliothèque">
                </form>';
    ?>
    </main>
    </div>
    <footer >
        <div class="footer">
            &copy; 2025 Films Téléchargement. Tous droits réservés.
        </div>
    </footer>  
</body>
</html>


