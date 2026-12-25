<?php

require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id'];

    $requete = $pdo->prepare("DELETE FROM presentations WHERE id = ?");
    $requete->execute([$id]);

    header('Location: index.php');
    exit;
}
?>