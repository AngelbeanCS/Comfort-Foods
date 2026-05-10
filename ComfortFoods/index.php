<?php 
include"includes/bdd.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comfort Foods</title>
    <link rel="icon" type="image/x-icon" href="img/svg/design/Logo.svg">
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/reset.css">
</head>
<body>
    <audio id="select-sound" src="../audio/mp3/dragon-studio-button-press-382713.mp3" preload="auto"></audio>

    <header>
        <img src="img/svg/design/Logo.svg" alt="Logo Comfort Foods">
    </header>

    <main>
        <div class="info--container">
            <h2>Grande ouverture</h2>
            <span>de</span>
            <h1>Comfort Foods</h1>
            <p>un restaurant qui place ses clients au première place. Nous avons à cœur de rendre tous nos plats accessibles à tous. Qu'il s'agisse d'une allergie, d'un régime alimentaire particulier ou d'une intolérance, nous accordons une grande importance au confort de chacun. <br> <br>  Bienvenue chez Comfort foods™ <br> <br> Ce site web est un simulateur « Créez votre propre menu » </p>
        </div>

            <!-- Bouton vers sandwich.php -->
            <?php
                echo '<a class="btn--action" href="./Page/sandwich.php">Commencer simulation</a>';
            ?>
    </main>

    <footer>
        <p>Copyright Comfort Foods 2024</p>
    </footer>

    <script src = "javascript/bouton.js"></script>
</body>
</html>