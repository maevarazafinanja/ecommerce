<?php

function produits_par_categorie($idCategorie)
{
    $db = Flight::db();

    $sql = "SELECT * FROM produit WHERE categorie_id = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$idCategorie]);

    return $stmt->fetchAll();
}

function fiche_produit($id)
{
    $db = Flight::db();

    $sql = "SELECT * FROM produit WHERE id = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$id]);

    return $stmt->fetch() ?: null;
}