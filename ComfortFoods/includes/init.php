<?php

session_start();

date_default_timezone_set("America/Toronto");

include "bdd.php";

/** Sélectionne toutes les entrées **/
function selectAll($nom_table, $colonnes = "*") {
    global $bdd;

    $sql = "
        SELECT $colonnes
        FROM $nom_table
    ";

    $stmt = $bdd->prepare($sql);
    $stmt->execute([]);
    return $stmt->fetchAll();
}
