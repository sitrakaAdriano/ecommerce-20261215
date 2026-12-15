<?php

function liste_categories()
{
    $sql = 'SELECT id, nom FROM categorie ORDER BY id';
    return Flight::db()->query($sql)->fetchAll();
}
