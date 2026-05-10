<?php 

// Démarrer la session pour stocker les données du sandwich
session_start();

// Stocker les données du sandwich dans la session
// Utiliser l'opérateur de coalescence nulle (??) pour éviter les erreurs si une clé n'est pas définie dans $_POST
// Permettre de stocker null pour les éléments non sélectionnés pour la validation ou l'affichage ultérieur
$_SESSION['sandwich'] = [
  'bread' => $_POST['bread'] ?? null,
  'vegetable' => $_POST['vegetable'] ?? null,
  'cheese' => $_POST['cheese'] ?? null,
  'meat' => $_POST['meat'] ?? null,
  'extra' => $_POST['extra'] ?? null,
  'sauce' => $_POST['sauce'] ?? null
];

// Inclure le fichier de connexion à la base de données pour pouvoir récupérer les données des boissons
include"../includes/bdd.php";

// DRINK
// Préparer la requête SQL pour récupérer tout les données de la table "drink"
  $sqlDrink = "
          SELECT *
          FROM drink
      ";

      $stmt = $bdd->prepare($sqlDrink);
      $stmt->execute([]);
      $drink = $stmt->fetchAll();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Breuvage</title>
    <link rel="icon" type="image/x-icon" href="../img/svg/design/Logo.svg">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/breuvage.css" />
    <link rel="stylesheet" href="../css/reset.css" />
  </head>
  
  <body>

  <!-- MUSIC / AUDIO -->
  <audio id="select-sound" src="../audio/mp3/freesound_community-pencil-writing-on-paper-84424.mp3" preload="auto"></audio>
  <audio id="bg-music" autoplay loop>
  <source src="../audio/wav/Ladida_Jazz.wav" type="audio/wav">
  </audio>
  <audio id="select-sound" src="../audio/mp3/dragon-studio-button-press-382713.mp3" preload="auto"></audio>


  <div class="breuvage-container">
    <h1>Choisissez maintenant votre boisson</h1>

    <!-- FORMULAIRE DE SELECTION DE BOISSON -->
    <form action="votrenom.php" method="POST">
        <section class="section-breuvage">
          <!-- Pour chaque type de boisson -->
          <?php foreach ($drink as $drink): ?>
                  <div class="drink-container">
                      <img
                          id="img-drink<?= $drink["id"] ?>"
                          src="../img/svg/<?= $drink["typeDrink"] ?>.svg"
                          alt="<?= $drink["typeDrink"] ?>"
                          class="drink-image">

                      <div class="input-container">
                        
                        <input
                        type="radio"
                        name="drink"
                        id="drink-<?= $drink["id"] ?>"
                        value="<?= $drink["id"] ?>"
                        data-image="img-drink<?= $drink["id"] ?>">
                        
                        
                        <label for="drink-<?= $drink["id"] ?>">
                          <?= $drink["typeDrink"] ?>
                        </label>


                      </div>


                  </div>
          <?php endforeach; ?>
        </section>
        
        <!-- BOUTON VERS votrenom.php -->
        <button type="submit" class="btn--action">Compléter la commande</button>
    </form>

    </div>

    <!-- SCRIPTS -->
    <script src="../javascript/breuvage.js"></script>
    <script src="../javascript/music.js"></script>
    <script src="../javascript/bouton.js"></script>
</body>
</html>