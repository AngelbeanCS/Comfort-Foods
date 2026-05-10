<?php 

// Commencer la session pour stocker les données de la commande
session_start();

include"../includes/bdd.php";

// Récupérer les données de la base de données pour chaque catégorie d'ingrédients

// PAIN
// Préparer la requête SQL pour récupérer tout les données de la table "bread"
  $sqlBread = "
          SELECT *  
          FROM bread
      ";

      $stmt = $bdd->prepare($sqlBread);
      $stmt->execute([]);
      $bread = $stmt->fetchAll();


// LÉGUMES
// Préparer la requête SQL pour récupérer tout les données de la table "vegetable"
  $sqlVegetable = "
          SELECT *
          FROM vegetable
      ";

      $stmt = $bdd->prepare($sqlVegetable);
      $stmt->execute([]);
      $vegetable = $stmt->fetchAll();

// FROMAGES
// Préparer la requête SQL pour récupérer tout les données de la table "cheese"
  $sqlCheese = "
          SELECT *
          FROM cheese
      ";

      $stmt = $bdd->prepare($sqlCheese);
      $stmt->execute([]);
      $cheese = $stmt->fetchAll();

// VIANDE
// Préparer la requête SQL pour récupérer tout les données de la table "meat"
  $sqlMeat = "
          SELECT *
          FROM meat
      ";

      $stmt = $bdd->prepare($sqlMeat);
      $stmt->execute([]);
      $meat = $stmt->fetchAll();

// EXTRA
// Préparer la requête SQL pour récupérer tout les données de la table "extra"
  $sqlExtra = "
          SELECT *
          FROM extra
      ";

      $stmt = $bdd->prepare($sqlExtra);
      $stmt->execute([]);
      $extra = $stmt->fetchAll();

// SAUCE
// Préparer la requête SQL pour récupérer tout les données de la table "sauce"
  $sqlSauce = "
          SELECT *
          FROM sauce
      ";

      $stmt = $bdd->prepare($sqlSauce);
      $stmt->execute([]);
      $sauce = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>Créateur de Sandwich</title>
  <link rel="icon" type="image/x-icon" href="../img/svg/design/Logo.svg">
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1" />
  <link rel="stylesheet" href="../css/sandwich.css" />
  <link rel="stylesheet" href="../css/reset.css" />
  
</head>

<body>

<!-- MUSIC / AUDIO -->
  <audio id="select-sound" src="../audio/mp3/freesound_community-pencil-writing-on-paper-84424.mp3" preload="auto"></audio>
  <audio id="bg-music" autoplay loop>
  <source src="../audio/wav/Ladida_Jazz.wav" type="audio/wav">
  </audio>
  <audio id="select-sound" src="../audio/mp3/dragon-studio-button-press-382713.mp3" preload="auto"></audio>


  <!-- CREATEUR DE SANDWICH -->
  <div class="createur-sandwich">
    <h1>Étape 1 : Préparez votre sandwich</h1>
    <p>Sélectionnez les ingrédients de votre sandwich</p>
    <div class="order-check">

      <!-- COMMENCEMENT DE LA COMMANDE -->
      <form action="breuvage.php" method="POST">

      
        <!-- PAIN -->
        <section class="section-ingredient">
          <h3>Pain</h3>
          <!-- Pour chaque type de pain -->
          <?php foreach ($bread as $itemBread): ?>
                  <div class="ingredient-container">
                      <div class="input-container">
                        
                        <label for="bread-<?= $itemBread["id"] ?>">
                          <?= $itemBread["typeBread"] ?>
                        </label>

                        <input
                        type="radio"
                        name="bread"
                        id="bread-<?= $itemBread["id"] ?>"
                        value="<?= $itemBread["id"] ?>"
                        data-image="img-bread<?= $itemBread["id"] ?>">



                      </div>


                      <img
                          id="img-bread<?= $itemBread["id"] ?>"
                          src="../img/svg/<?= $itemBread["typeBread"] ?>.svg"
                          alt="<?= $itemBread["typeBread"] ?>"
                          class="bread-image">
                  </div>
          <?php endforeach; ?>
        </section>


        <!-- LÉGUMES -->
        <section class="section-ingredient">
          <h3> légumes </h3>
          <?php foreach ($vegetable as $itemVegetable): ?>
                  <div class="ingredient-container">
                      <div class="input-container">
                        
                        <label for="vegetable-<?= $itemVegetable["id"] ?>">
                          <?= $itemVegetable["typeVegetable"] ?>
                        </label>

                        <input
                        type="radio"
                        name="vegetable"
                        id="vegetable-<?= $itemVegetable["id"] ?>"
                        value="<?= $itemVegetable["id"] ?>"
                        data-image="img-vegetable<?= $itemVegetable["id"] ?>">


                      </div>


                      <img
                          id="img-vegetable<?= $itemVegetable["id"] ?>"
                          src="../img/svg/<?= $itemVegetable["typeVegetable"] ?>.svg"
                          alt="<?= $itemVegetable["typeVegetable"] ?>"
                          class="vegetable-image">
                  </div>
          <?php endforeach; ?>
        </section>


        <!-- FROMAGE -->
        <section class="section-ingredient">
          <h3>Fromage</h3>
          <?php foreach ($cheese as $itemCheese): ?>
                  <div class="ingredient-container">
                      <div class="input-container">
                        
                        <label for="cheese-<?= $itemCheese["id"] ?>">
                          <?= $itemCheese["typeCheese"] ?>
                        </label>

                        <input
                        type="radio"
                        name="cheese"
                        id="cheese-<?= $itemCheese["id"] ?>"
                        value="<?= $itemCheese["id"] ?>"
                        data-image="img-cheese<?= $itemCheese["id"] ?>">


                      </div>


                      <img
                          id="img-cheese<?= $itemCheese["id"] ?>"
                          src="../img/svg/<?= $itemCheese["typeCheese"] ?>.svg"
                          alt="<?= $itemCheese["typeCheese"] ?>"
                          class="cheese-image">
                  </div>
          <?php endforeach; ?>
        </section>


        <!-- VIANDE -->
        <section class="section-ingredient">
          <h3>Viande</h3>
          <?php foreach ($meat as $itemMeat): ?>
                  <div class="ingredient-container">
                      <div class="input-container">
                        
                        <label for="meat-<?= $itemMeat["id"] ?>">
                          <?= $itemMeat["typeMeat"] ?>
                        </label>

                        <input
                        type="radio"
                        name="meat"
                        id="meat-<?= $itemMeat["id"] ?>"
                        value="<?= $itemMeat["id"] ?>"
                        data-image="img-meat<?= $itemMeat["id"] ?>">


                      </div>


                      <img
                          id="img-meat<?= $itemMeat["id"] ?>"
                          src="../img/svg/<?= $itemMeat["typeMeat"] ?>.svg"
                          alt="<?= $itemMeat["typeMeat"] ?>"
                          class="meat-image">
                  </div>
          <?php endforeach; ?>
        </section>


        <!-- EXTRA -->
        <section class="section-ingredient">
          <h3> Extra </h3>
          <?php foreach ($extra as $itemExtra): ?>
                  <div class="ingredient-container">
                      <div class="input-container">
                        
                        <label for="extra-<?= $itemExtra["id"] ?>">
                          <?= $itemExtra["extra"] ?>
                        </label>

                        <input
                        type="radio"
                        name="extra"
                        id="extra-<?= $itemExtra["id"] ?>"
                        value="<?= $itemExtra["id"] ?>"
                        data-image="img-extra<?= $itemExtra["id"] ?>">


                      </div>


                      <img
                          id="img-extra<?= $itemExtra["id"] ?>"
                          src="../img/svg/<?= $itemExtra["extra"] ?>.svg"
                          alt="<?= $itemExtra["extra"] ?>"
                          class="extra-image">
                  </div>
          <?php endforeach; ?>
        </section>


        <!-- SAUCE -->
        <section class="section-ingredient">
          <h3>Sauce</h3>
          <?php foreach ($sauce as $itemSauce): ?>
                  <div class="ingredient-container">
                      <div class="input-container">
                        
                        <label for="sauce-<?= $itemSauce["id"] ?>">
                          <?= $itemSauce["typeSauce"] ?>
                        </label>

                        <input
                        type="radio"
                        name="sauce"
                        id="sauce-<?= $itemSauce["id"] ?>"
                        value="<?= $itemSauce["id"] ?>"
                        data-image="img-sauce<?= $itemSauce["id"] ?>">

                      </div>


                      <img
                          id="img-sauce<?= $itemSauce["id"] ?>"
                          src="../img/svg/<?= $itemSauce["typeSauce"] ?>.svg"
                          alt="<?= $itemSauce["typeSauce"] ?>"
                          class="sauce-image">
                  </div>
          <?php endforeach; ?>
        </section> 


        <!-- BOUTON ALÉATOIRE -->
        <button type="button" id="randomizer" class="btn--randomizer">
            Choisis pour moi!
        </button>
        

        <!-- BOUTON VERS breuvage.php -->
        <button type="submit" class="btn--action">Breuvage</button>
      </form>

      </div>
          
        
  </div>

  <!-- Scripts -->
  <script src="../javascript/sandwich.js"></script> 
  <script src="../javascript/music.js"></script>
  <script src="../javascript/bouton.js"></script>
</body>

</html>