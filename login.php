<?php

$erreur = $_GET['erreur'];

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


    <main>
        <div class="form-container">

            <h1>Connexion</h1>
            <?php
                if(isset($erreur))
                {
                    echo'<p style= color:red;font-size:20px;>***'.$erreur.'***<p>';
                }
            ?>
            <form action="controller/authentification.controller.php" method="post" >
                <label for="lnom">Nom:</label>
                <input type="text" id="nom" name="nom" required><br><br>
                <label for="Password">Mot De Passe:</label><br>
                <input type="password" id="mdp" name="mdp" required><br>  
                <input type="submit" value="Se connecter">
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