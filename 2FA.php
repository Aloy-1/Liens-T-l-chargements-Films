<?php

    require_once __DIR__."/controller/SessionIntermediaire.php";
    
    $session = new SessionIntermediaire();
    session_start();
    $session->validerSession();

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
        <h1>Vérification de votre identité</h1>

        <form action="controller/2FAAuthentification.redirect.php" method="post">  
            <label for="Password">Entrer Le code reçu: </label><br>
            <input type="text" id="code" name="code" ><br>  
            <input type="submit" value="Submit">
        </form> 
          
    </main>
    <footer >
        <div class="footer">
            &copy; 2025 Films Téléchargement. Tous droits réservés.
        </div>
    </footer>  
</body>
</html>