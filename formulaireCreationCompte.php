<?php
$erreur = $_GET['erreur']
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

    <main class="form-container">
        <h1>Creation d'un compte</h1>
        <?php
            if (isset($erreur))
            {
                echo'<p style= color:red;font-size:20px;>***'.$erreur.'***<p>';
            }
        ?>

        <form action="./creationCompte.php" method="post">
            <label for="fNom">Nom:</label><br>
            <input type="text" id="nom" name="nom" required><br>
            <label for="lPrenom">Courriel:</label><br>
            <input type="text" id="courriel" name="courriel" required><br><br>
            <label for="Password">Mot De Passe:</label><br>
            <input type="password" id="mdp" name="mdp" required ><br>  
            <input type="submit" value="s'inscrire">
        </form> 
          
    </main>
    <footer >
        <div class="footer">
            &copy; 2025 Films Téléchargement. Tous droits réservés.
        </div>
    </footer>  
</body>
</html>