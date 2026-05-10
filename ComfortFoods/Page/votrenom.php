<?php

// Démarrage de la session pour stocker les données de la commande
session_start();

// Stocker les données de la boisson sélectionnée dans la session
// Utiliser l'opérateur de coalescence nulle (??) pour éviter les erreurs si la clé 'drink' n'est pas définie dans $_POST
// Permettre de stocker null pour les éléments non sélectionnés
$_SESSION['drink'] = $_POST['drink'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrez votre nom</title>
    <link rel="icon" type="image/x-icon" href="../img/svg/design/Logo.svg">
    <link rel="stylesheet" href="../css/votrenom.css">
    <link rel="stylesheet" href="../css/reset.css">
</head>
<body>

    <audio id="bg-music" autoplay loop>
    <source src="../audio/wav/Ladida_Jazz.wav" type="audio/wav">
    </audio>
    <audio id="select-sound" src="../audio/mp3/dragon-studio-button-press-382713.mp3" preload="auto"></audio>

    <div class="name-container">
        <h1>Entrez votre nom</h1>
        <!-- FORMULAIRE DE SAISIE DU NOM -->
        <form class="name-form" action="resultat.php" method="POST">
            <!-- CHAMP DE SAISIE DU NOM AVEC LIMITE DE CARACTERES -->
            <input type="text" name="username" placeholder="Votre nom" required maxlength="15">


            <!-- BOUTON VERS PAGE resultat.php -->
            <button class="btn--action" type="submit">Voir résultat</button>
        </form>
    </div>

    <script src="../javascript/music.js"></script>
    <script src="../javascript/bouton.js"></script>
</body>
</html>