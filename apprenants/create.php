<?php
require_once '../config/database.php';

$nombreApprenants = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    

    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $classe = $_POST['classe'];

    $requete = $pdo->prepare('SELECT COUNT(*) FROM apprenants WHERE email = ?');
    $requete->execute([$email]);
    $nombreApprenants = (int) $requete->fetchColumn();
    
    if($nombreApprenants == 0) {
        $requete = $pdo->prepare("
    INSERT INTO apprenants (nom_prenom, nom, prenom, email, classe)
    VALUES ( :nom_prenom, :nom, :prenom, :email, :classe)");
    $nom_prenom = $nom . " " . $prenom;

    $requete->execute([
    ':nom_prenom' => $nom_prenom,
    ':nom' => $nom,
    ':prenom' => $prenom,
    ':email' => $email,
    ':classe' => $classe
    ]);

    header('Location: index.php');
    exit;
    }
    
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un apprenant · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.php">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="../index.php">Statistiques</a>
            <a href="../sujets/index.php">Sujets</a>
            <a href="../apprenants/index.php">Apprenants</a>
            <a href="../presentations/index.php">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Ajouter un apprenant</h1>
        <p class="subtitle">Inscrire un apprenant dans VeilleHub.</p>
    </div>
    <a class="btn btn-light" href="../apprenants/index.php">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
 <?php if ($nombreApprenants > 0){
    echo '<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
        <li>L adresse email n est pas valide.</li>
    </ul>
</div>';
}
?>
<!-- <div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
        <li>L'adresse email n'est pas valide.</li>
    </ul>
</div> -->

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="" novalidate>
        <div class="form-row">
            <div>
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
            </div>
            <div>
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>">
            </div>
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="prenom.nom@example.com">
        </div>

        <div>
            <label for="classe">Classe <span class="hint">(A1 par défaut)</span></label>
            <input type="text" id="classe" name="classe" value="<?= htmlspecialchars($_POST['classe'] ?? 'A1') ?>">
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer</button>
            <a class="btn btn-light" href="../apprenants/index.html">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
