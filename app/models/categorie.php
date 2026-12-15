<?php

function liste_categories()
{
    $db = Flight::db();

    $sql = "SELECT * FROM categorie ORDER BY id";
    $stmt = $db->query($sql);

    return $stmt->fetchAll();
}