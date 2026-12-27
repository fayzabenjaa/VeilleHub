<?php
require_once '../config/database.php';

$requete = $pdo->query('select * from apprenants;');

$apprenants = $requete->fetchAll();

$requete = $pdo->query('select * from sujets;');

$sujets = $requete->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $apprenant_id = $_POST['apprenant_id'];
    $sujet_id = $_POST['sujet_id'];
    $date_presentation = $_POST['date_presentation'];

    $requete = $pdo->prepare('select COUNT(*) FROM presentations WHERE apprenant_id = :apprenant_id AND sujet_id = :sujet_id');

    $requete->execute([
        ':apprenant_id' => $apprenant_id,
        ':sujet_id' => $sujet_id
    ]);

    $existe = $requete->fetchColumn();

    if ($existe > 0) {
        $erreur = "Cet apprenant a déjà présenté ce sujet.";
    } else {

        $requete = $pdo->prepare("
            INSERT INTO presentations 
            (apprenant_id, sujet_id, date_presentation)
            VALUES (:apprenant_id, :sujet_id, :date_presentation)
        ");

        $requete->execute([
            ':apprenant_id' => $apprenant_id,
            ':sujet_id' => $sujet_id,
            ':date_presentation' => $date_presentation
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
    <title>Planifier une présentation · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.html">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="../index.html">Statistiques</a>
            <a href="../sujets/index.html">Sujets</a>
            <a href="../apprenants/index.html">Apprenants</a>
            <a href="../presentations/index.html">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Planifier une présentation</h1>
        <p class="subtitle">Choisir un apprenant, un sujet et une date.</p>
    </div>
    <a class="btn btn-light" href="../presentations/index.html">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
<?php if (isset($erreur)) : ?>
    <div class="alert alert-error">
        Merci de corriger les erreurs suivantes :
        <ul>
            <li><?= htmlspecialchars($erreur) ?></li>
        </ul>
    </div>
<?php endif; ?>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="" novalidate>
        <div class="form-row">
            <div>
                <label for="apprenant_id">Apprenant</label>
                <select id="apprenant_id" name="apprenant_id">
                    <option value="">— Choisir un apprenant —</option>
                    <?php foreach ($apprenants as $apprenant) : ?>
                        <option value="<?= $apprenant['id'] ?>"> <?= htmlspecialchars($apprenant['nom_prenom']) ?> </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="sujet_id">Sujet</label>
                <select id="sujet_id" name="sujet_id">
                    <option value="">— Choisir un sujet —</option>
                    <?php foreach ($sujets as $sujet) : ?>
                        <option value="<?= $sujet['id'] ?>">  <?= htmlspecialchars($sujet['titre']) ?> </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div>
            <label for="date_presentation" >Date de la présentation</label>
            <input type="date" id="date_presentation" name="date_presentation" value="">
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Planifier</button>
            <a class="btn btn-light" href="../presentations/index.html">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
