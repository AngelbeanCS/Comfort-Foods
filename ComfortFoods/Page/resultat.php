<?php 

// Démarrage de la session pour stocker les données de la commande
session_start();

// Inclure le fichier de connexion à la base de données pour pouvoir récupérer les données des ingrédients et de la boisson
include "../includes/bdd.php";

// Stocker les données du sandwich dans la session
// Utiliser l'opérateur de coalescence nulle (??) pour éviter les erreurs si une clé n'est pas définie dans $_POST
// Permettre de stocker null pour les éléments non sélectionnés pour la validation ou l'affichage ultérieur
$_SESSION['name'] = $_POST['username'] ?? $_SESSION['name'] ?? null;

// Récupérer les données du sandwich et de la boisson depuis la session pour les utiliser dans la page résultat
$sandwich = $_SESSION['sandwich'] ?? [];
$drink = $_SESSION['drink'] ?? null;
$name = $_SESSION['name'] ?? null;

// Récupérer les données de chaque ingrédient et de la boisson sélectionnés pour les afficher dans la page résultat
// Utiliser des requêtes préparées pour éviter les injections SQL et garantir la sécurité de l'application
// 

// PAIN
$sql = "SELECT * FROM bread WHERE id = ?";
$stmt = $bdd->prepare($sql);
$stmt->execute([$sandwich['bread']]);
$breadData = $stmt->fetch();

// LÉGUMES
$sql = "SELECT * FROM vegetable WHERE id = ?";
$stmt = $bdd->prepare($sql);
$stmt->execute([$sandwich['vegetable']]);
$vegetableData = $stmt->fetch();

// FROMAGE
$sql = "SELECT * FROM cheese WHERE id = ?";
$stmt = $bdd->prepare($sql);
$stmt->execute([$sandwich['cheese']]);
$cheeseData = $stmt->fetch();

// VIANDE
$sql = "SELECT * FROM meat WHERE id = ?";
$stmt = $bdd->prepare($sql);
$stmt->execute([$sandwich['meat']]);
$meatData = $stmt->fetch();

// SAUCE
$sql = "SELECT * FROM sauce WHERE id = ?";
$stmt = $bdd->prepare($sql);
$stmt->execute([$sandwich['sauce']]);
$sauceData = $stmt->fetch();

// EXTRA
$sql = "SELECT * FROM extra WHERE id = ?";
$stmt = $bdd->prepare($sql);
$stmt->execute([$sandwich['extra']]);
$extraData = $stmt->fetch();

// BOISSON
$sql = "SELECT * FROM drink WHERE id = ?";
$stmt = $bdd->prepare($sql);
$stmt->execute([$drink]);
$drinkData = $stmt->fetch();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Votre Commande</title>

    <link rel="icon" type="image/x-icon" href="../img/svg/design/Logo.svg">

    <link rel="stylesheet" href="../css/resultat.css">
    <link rel="stylesheet" href="../css/reset.css">
</head>

<body>
    <audio id="bg-music" autoplay loop>
    <source src="../audio/wav/Ladida_Jazz.wav" type="audio/wav">
    </audio>


<!-- LOADING ANIMATION -->
<div class="loading-wrapper">
  <div class="kochab ball"><img src="../img/svg/design/kochab.svg" alt="kochab"></div>
  <div class="pherkab ball"><img src="../img/svg/design/pherkab.svg" alt="pherkab"></div>
  <div class="polaris ball"><img src="../img/svg/design/polaris.svg" alt="polaris"></div>
  <div class="yildun ball"><img src="../img/svg/design/yildun.svg" alt="yildun"></div>
</div>
    
<div class="commande-container">

    <h2>
        Commande de <span><?= htmlspecialchars($name) ?></span>
    </h2>

    <!-- DRINK -->
    <img 
        src="<?= $drinkData['url'] ?? '' ?>" 
        alt="" 
        class="drink-image"
    >

    <!-- SANDWICH -->
    <div class="sandwich">

        <!-- BREAD -->
        <img 
            id="img-bread<?= $breadData['id'] ?>" 
            src="<?= $breadData['url'] ?? '' ?>" 
            alt="" 
            class="bread-image"
        >

        <!-- VEGETABLE -->
        <img 
            id="img-vegetable<?= $vegetableData['id'] ?>" 
            src="<?= $vegetableData['url'] ?? '' ?>" 
            alt="" 
            class="vegetable-image"
        >

        <!-- CHEESE -->
        <img 
            id="img-cheese<?= $cheeseData['id'] ?>" 
            src="<?= $cheeseData['url'] ?? '' ?>" 
            alt="" 
            class="cheese-image"
        >

        <!-- MEAT -->
        <img 
            id="img-meat<?= $meatData['id'] ?>" 
            src="<?= $meatData['url'] ?? '' ?>" 
            alt="" 
            class="meat-image"
        >

        <img 
            id="img-extra<?= $extraData['id'] ?>" 
            src="<?= $extraData['url'] ?? '' ?>" 
            alt="" 
            class="extra-image"
        >

        <img 
            id="img-sauce<?= $sauceData['id'] ?>" 
            src="<?= $sauceData['url'] ?? '' ?>" 
            alt="" 
            class="sauce-image"
        >

        <img 
            id="img-bread<?= $breadData['id'] ?>" 
            src="<?= $breadData['url2'] ?? '' ?>" 
            alt="" 
            class="bread-image2"
        >

    </div>

    <!-- ORDER SUMMARY -->
    <section class="check">
        <h3>Merci d'avoir fait vos achats chez <br> Comfort Foods</h3>
        <img src="../img/svg/design/Logo.svg" alt="Logo Comfort Foods">
        <h3>Votre Commande</h3>


        <!-- INGREDIENTS -->
        <p>
            <strong>Pain :</strong> 
            <?= $breadData['typeBread'] ?? 'Aucun' ?>
        </p>

        <p>
            <strong>Légume :</strong> 
            <?= $vegetableData['typeVegetable'] ?? 'Aucun' ?>
        </p>

        <p>
            <strong>Fromage :</strong> 
            <?= $cheeseData['typeCheese'] ?? 'Aucun' ?>
        </p>

        <p>
            <strong>Viande :</strong> 
            <?= $meatData['typeMeat'] ?? 'Aucun' ?>
        </p>

        <p>
            <strong>Sauce :</strong> 
            <?= $sauceData['typeSauce'] ?? 'Aucun' ?>
        </p>

        <p>
            <strong>Extra :</strong> 
            <?= $extraData['extra'] ?? 'Aucun' ?>
        </p>

        <p>
            <strong>Boisson :</strong> 
            <?= $drinkData['typeDrink'] ?? 'Aucun' ?>
        </p>

    </section>


    <!-- BOUTON vers index.php -->
    <a href="../index.php" class="btn--action">Recommencer</a>

</div>

<script src="../javascript/music.js"></script>
<script src="../javascript/loading.js"></script>
<script src="../javascript/bouton.js"></script>
</body>
</html>