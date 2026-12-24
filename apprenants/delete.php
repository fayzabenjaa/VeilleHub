<?php

require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id = (int) $_POST['id'];

    $requete = $pdo->prepare('SELECT COUNT(*) FROM presentations WHERE apprenant_id = ?');
    $requete->execute([$id]);
    $nombrePresentations = $requete->fetchColumn();

    if ($nombrePresentations > 0) {
        header('Location: index.php?error=presented');
        exit;
    }else{
     $requete = $pdo->prepare("DELETE FROM apprenants WHERE id = ?");
    $requete->execute([$id]);

    header('Location: index.php');
    exit;
    }

}
?>