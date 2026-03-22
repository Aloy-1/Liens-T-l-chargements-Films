<?php
    require_once __DIR__."/controller/SessionFinale.controller.php";
    
    $session = new SessionFinale();
    session_start();
    $session->validerSession();

    $nom = $_SESSION['nom'];

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script src="./scripts/scripts.js"></script>
    <link rel="stylesheet" href="./css/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Films-Liens-Téléchargements</title>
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
        <h1>Obtenir des liens de films</h1>

        <div class="form-container">
            <form action="films.php"  name="critères"  onsubmit="return(validationCritèreChoisi(this));" method="post">
                <h2>Critères de recherche</h2>
                <p id="_genre"> Genres: </p>
                    <fieldset>
                        <legend></legend>
                        <div>
                            <input type="checkbox" id="IDaction" name="cbx[]" value="1" />
                            <label for="action">Action</label>
                        </div>
                        <div>
                            <input type="checkbox" id="IDromantique" name="cbx[]" value="2" />
                            <label for="romantique">Romantique</label>
                        </div>
                        <div>
                            <input type="checkbox" id="IDscience" name="cbx[]" value="3" />
                            <label for="science">Science Fiction</label>
                        </div>
                    </fieldset>

                <p id="_langue"> Langues: </p>
                    <fieldset> <legend></legend>
                        <div>
                            <label for="btnradio1"> Français
                                <input type="radio" name="btnradio" id="btnradio1" value="1">
                            </label>
                        </div>
                        <div>
                            <label for="btnradio2"> Anglais
                            <input type="radio" name="btnradio" id="btnradio2" value="2">
                            </label>
                        </div>
                                        
                    </fieldset>
                <div style="margin-top: 1em;">
              
                    <label for="search" style="color:#ff4b2b; font-size: 25px; font-weight: bold;">Rechercher par nom :
                    <input type="text" id="search" placeholder="Entrez un titre..." name="titre" >
                    </label>
                               
                    <input type="submit" value="Rechercher" id="recherche" >
                </div>
            </form>
        </div>

        
    </main>
    <footer >
        <div class="footer">
            &copy; 2025 Films Téléchargement. Tous droits réservés.
        </div>
    </footer>  
</body>
</html>


