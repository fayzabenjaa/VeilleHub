
<?php
require_once 'config/database.php';

echo "Connexion réussie";

$requete = $pdo->query('SELECT * FROM sujets');

$sujets = $requete->fetchAll();

foreach ($sujets as $sujet) {
    echo $sujet['titre'] . "<br>";
}