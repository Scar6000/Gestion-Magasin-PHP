<?php
$host = "localhost";
$user = "root";
$pw = "";
$ndb = "magasin";

// Création de la connexion
$con = mysqli_connect($host, $user, $pw, $ndb);

// Vérification si la connexion fonctionne
if (!$con) {
    die("La connexion a échoué : " . mysqli_connect_error());
}
?>