<?php

function produits_par_categorie($idCategorie)
{
    $stmt = Flight::db()->prepare(
        'SELECT id, nom, prix, description, note, photo, categorie_id
         FROM produit
         WHERE categorie_id = :categorie_id
         ORDER BY id'
    );
    $stmt->execute(['categorie_id' => $idCategorie]);
    return $stmt->fetchAll();
}
