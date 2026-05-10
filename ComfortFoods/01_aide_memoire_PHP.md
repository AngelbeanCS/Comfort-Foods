- [PHP](#php)
- [Lancer le serveur](#lancer-le-serveur)
- [Variables](#variables)
- [Opérateurs](#opérateurs)
- [Conditions](#conditions)
- [Boucles](#boucles)
- [Tableaux](#tableaux)
- [Fonctions](#fonctions)
- [Fichiers multiples](#fichiers-multiples)
- [Combiner HTML et PHP](#combiner-html-et-php)


# PHP
- Documentation: https://www.php.net/manual/en/
- Autre lien utile: https://learnxinyminutes.com/docs/php/

Un fichier PHP est simplement un fichier HTML avec une extension `.php` plutôt que `.html`.

À l'intérieur de ce type de fichier, on écrit notre PHP entre la balise ouvrante `<?php` et la balise fermante `?>`:

```php
<?php echo "Hello World"; ?>
```

Ou sur plusieurs lignes:

```php
<?php 
echo "Hello World"; 
?>
```

Ces "balises" PHP seront exécutées par un serveur PHP et produira le HTML final envoyé au navigateur.

## Lancer le serveur

Pour voir les résultats, il faut lancer le serveur php avec la commande:

```sh
php -S localhost:8000
```


## Variables
- Pas de types à déclarer
- Aucune différence entre créer et changer la valeur
- Débutent par un `$` (ex: `$chat`)
- Portée (scope) par block comme en `C#` et `Javascript`.

```php
// String (textes)
$cours = "Web 4 Logique";

// Number (nombres à virgule ou pas)
$session = 4;
$temperature = -32.5

// Boolean
$php_est_facile = true;
$csharp_est_facile = false;

// Array (tableau)
$competences = [
    "HTML", 
    "CSS", 
    "JS",
    "C#", // << cette dernière virgule est fortement suggérée
];

// Associative array (tableau associatif, comme les dictionnaires en C# ou les objets en JS)
$films = [
    "Totoro" => 1988,
    "Kiki's Delivery Service" => 1989,
    "Princess Mononoke" => 1997,
    "Howl's Moving Castle" => 2004,
];
```

Pour afficher une variable dans  le HTML, on peut utiliser la commande `echo` suivi du contenu à afficher.

```php
<?php echo $cours; ?>
```

Pour afficher à des fins de débuggage le contenu d'un variable, on peut utiliser la fonction `var_dump()`.

```php
<?php var_dump($films); ?>
```


## Opérateurs
Les opérateurs habituels sont disponibles: `+, -, /, *, %, <, >, <=, >=, ==`.

Pour concaténer deux string, on utilise le `.` :
```php
$prenom = "Julien";
$nom_complet = $prenom . " Duranleau";
```


## Conditions
Identique à JS et C#

```php
if ($session >= 4) {
    echo "Plus de la moîtié du DEC de fait! On lâche pas!";
} else {
    echo "Tu n'as aucune idée dans quoi tu t'embarques...";
}
```


## Boucles
Pour des nombres:
```php
for ($i = 0; $i < 3; $i++) {
    echo "<p>" . $i . "</p>";
}

/*
    <p>0</p>
    <p>1</p>
    <p>2</p>
*/
```

Pour les tableaux:
```php
$noms = ["Bob", "Alfred", "Carole"];

foreach($noms as $nom) {
    echo "<p>" . $nom . "</p>";
}

/*
    <p>Bob</p>
    <p>Alfred</p>
    <p>Carole</p>
*/
```


## Tableaux
En PHP, il existe deux types de tableaux.

- **Les tableaux à index** (comme C# et JS)
- **Les tableaux associatifs** (comme les dictionnaires en C# et les object literal en JS)

### Tableau à index
```php
$noms = ["Bob", "Alfred", "Carole"];

echo $noms[0]; // Bob

// Ajouter à la fin d'un tableau:
$noms[] = "Conan";

// Supprimer un élément:
unset($noms[1]);

var_dump($noms); // Bob, Carole, Conan
```

### Tableau associatif
```php
$mois_en_fr = [
    "january" => "Janvier",
    "february" => "février",
    "march" => "mars",
    // ...
    "what" => "huhhhh....",
];

echo $mois_en_fr["february"]; // février

// Ajouter un élément:
$mois_en_fr["april"] = "avril";

// Supprimer un élément:
unset($mois_en_fr["what"]);

var_dump($mois_en_fr);
```


## Fonctions
Les fonctions agissent sensiblement de la même façon que C# et JS.

Toutefois, contrairement à JS, les fonctions en PHP n'ont **pas** accès aux variables "globales" déclarées à l'extérieur de la fonction.

```php
function hello($nom) {
    return "Hello " . $nom; // concatenation avec "."
}

echo hello("World");
```


## Fichiers multiples
Si une partie du code doit être utilisé par plusieurs pages, il est possible de l'écrire dans un fichier PHP externe et l'inclure dans toutes les pages nécessaires.

Une bonne compréhension et utilisation de ce concept est **TRÈS** important.

```php
// index.php
include("config.php");
include("phrases.php");

echo $bonjour[$lang];
```

```php
// config.php

$lang = "francais";
```

```php
// phrases.php

$bonjour = [
    "francais" => "Bonjour",
    "anglais" => "Hi",
    "espagnol" => "Hola",
];
```

Une autre utilisation fréquente est d'avoir les bouts du HTML qui ne changent pas dans un fichier à part:

```php
<!DOCTYPE html>
<html lang="fr">
    <head>
        <?php include("head.html"); ?>
        <title>Document</title>
    </head>
    <body>
        <?php include("menu.html"); ?>
        <?php include("header.html"); ?>

        Le contenu unique de la page ici

        <?php include("footer.html"); ?>
    </body>
</html>
```


## Combiner HTML et PHP
Plutôt que d'essayé de créer les balises dans le PHP avec de la concatenation, il est souvent plus pratique de combiner HTML et PHP.

- Version concatenation:
```php
<?php
for ($i = 0; $i < 2; $i++) {
    echo "<p>" . $i . "</p>";
}
?>
```

- Version HTML et PHP mélangés:
```php
<?php for ($i = 0; $i < 2; $i++) { ?>
    <p><?php echo $i ?></p>
<?php } ?>
```

Pour se faciliter la tâche, il existe quelques syntaxes alternatives.

- Plutôt que `<?php echo $qqchose ?>`, nous pouvons faire: `<?= $qqchose ?>`
- Afin d'éviter les accolades seules, on peut les remplacer par des mots clés

Ce qui nous donne au final:
```php
<?php for ($i = 0; $i < 2; $i++): ?>
    <p><?= $i ?></p>
<?php endfor ?>
```
