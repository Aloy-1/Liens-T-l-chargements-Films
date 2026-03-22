<?php

require_once __DIR__.'/repository/classe/insertLiens.classe.php';
require_once __DIR__.'/repository/classe/SelectLiens.classe.php';
require_once __DIR__.'/inserer.Lire.Liens.Utilisateur.php';

require_once __DIR__."/controller/SessionFinale.controller.php";



$session = new SessionFinale();
session_start();
$session->validerSession();

try {
    $nom = $_SESSION['nom'];

    $tableaulien = array();

    if(!empty($_POST['action']))
    {
        $lienActionChoisi = filter_var_array($_POST['action'], FILTER_SANITIZE_STRING);    
    }
    if(!empty($_POST['romantique']))
    {
        $lienRomantiqueChoisi = filter_var_array($_POST['romantique'], FILTER_SANITIZE_STRING);
    }
    if(!empty($_POST['science']))
    {
        $lienFictionChoisi = filter_var_array($_POST['science'], FILTER_SANITIZE_STRING);
    }


    if ($lienActionChoisi != null )
    {
        array_push($tableaulien, $lienActionChoisi);
    }

    if ($lienRomantiqueChoisi != null)
    {
        array_push($tableaulien, $lienRomantiqueChoisi);
    }

    if ($lienFictionChoisi !=  null)
    {
        array_push($tableaulien, $lienFictionChoisi);
    }


    $liens = array();

    foreach ($tableaulien as $tableau) {
        $liens = array_merge($liens, $tableau);
    }

    foreach ($liens as $lien) 
    {
        insererLiensChoisi($nom,$lien);
    }

    $liensUtilisateur = lireLiensUtilisateur($nom);



    $tableauLienJason = json_encode($liensUtilisateur);

} catch(Exception $e) {
    header("Location: deconnexion.php");
}




?>
<!DOCTYPE html>
<html lang="en">
<head>

    <link rel="stylesheet" href="./css/style.css">
    <script src="./scripts/scripts.js"></script>
    <script>
        function GenererTableau()
        {
        
           var nom = '<?php echo $nom;?>';
            var tableau = '<?php echo $tableauLienJason; ?>'; 
            var tableauLien =  JSON.parse(tableau);
            var corps = document.getElementById("corps");
            var tableauBibliotheque = document.createElement("table");
            var contenuTableau = document.createElement("tbody");
            
        
   
                for (let i = 0; i < tableauLien.length; i++) 
                {
                    var ligne = document.createElement("tr");

                    for (let j = 0; j < 2; j++) 
                    {

                        if (j == 0)
                        {
                            let cellule = document.createElement("td");
                            let contenuCellule = document.createTextNode(tableauLien[i]);
                            cellule.appendChild(contenuCellule);
                            ligne.appendChild(cellule);
                        }

                        if (j == 1)
                        {
                            let cellule = document.createElement("td");
                            let boutonSupprimer = document.createElement("button");
                            boutonSupprimer.textContent = "Supprimer";

                            boutonSupprimer.setAttribute("onclick","supprimerLienBibliotheque(event,'"+nom +"')");
                            cellule.appendChild(boutonSupprimer);
                            ligne.appendChild(cellule);                       
                        }
                    
                    }
                    contenuTableau.appendChild(ligne);   
                    
                }  
               
                
            
            tableauBibliotheque.appendChild(contenuTableau);   
            corps.appendChild(tableauBibliotheque);
         
            }


    </script>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Document</title>
</head>
<body onload="GenererTableau()" id="corps"> 
<header>
        <div class="entête">
            <?echo
                "
                        <p><strong>Bienvenue ".$nom."</strong></p>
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
    <h1>Bibliothèque</h1>
    <footer >
        <div class="footer">
            &copy; 2025 Films Téléchargement. Tous droits réservés.
        </div>
    </footer> 
    </main>

</body>
</html>






