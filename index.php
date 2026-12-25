
<?php
require_once 'config/database.php';

$requete = $pdo->query('select count(*) from sujets');
$sujets_count = (int) $requete->fetchColumn();

$requete= $pdo->query('select count(*) from apprenants');
$apprenants_count = (int) $requete->fetchColumn();

$requete= $pdo->query('select count(*) from presentations');
$presentations_count = (int) $requete->fetchColumn();

$requete = $pdo->query('select avg(note) from presentations');
$note_avg = (int) $requete->fetchColumn();

$requete = $pdo->query('select categorie, count(*) as nb_categorie from sujets as s group by categorie');
$categories = $requete->fetchAll();

$requete = $pdo->query('select a.nom_prenom, p.note from apprenants as a left join presentations as p on a.id = p.apprenant_id order by note desc limit 3');
$tob_apprenants = $requete->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques · VeilleHub</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="index.html">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="index.html">Statistiques</a>
            <a href="sujets/index.html">Sujets</a>
            <a href="apprenants/index.html">Apprenants</a>
            <a href="presentations/index.html">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Statistiques</h1>
        <p class="subtitle">Le suivi des veilles de la classe en un coup d'œil.</p>
    </div>
</div>

<!-- Chiffres clés -->
<section class="kpis">
    <div class="kpi">
        <div class="kpi-value"><?= htmlspecialchars($apprenants_count) ?></div>
        <div class="kpi-label">Apprenants</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"> <?= htmlspecialchars($sujets_count) ?></div>
        <div class="kpi-label">Sujets de veille</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?= htmlspecialchars($presentations_count) ?></div>
        <div class="kpi-label">Présentations</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?= htmlspecialchars($note_avg) ?></div>
        <div class="kpi-label">Note moyenne / 20</div>
    </div>
</section>

<!-- Statistiques détaillées -->
<div class="grid-2">
    <section class="card">
        <h2>Note moyenne par sujet</h2>
        <ul class="list">
            <li><span>Docker pour les débutants</span><strong>16.5</strong></li>
            <li><span>Les jointures SQL</span><strong>15.0</strong></li>
            <li><span>Git : les branches</span><strong>13.8</strong></li>
        </ul>
    </section>

    <section class="card">
        <h2>Top 3 des apprenants</h2>
        <ul class="list">
            <?php foreach($tob_apprenants as $tob_apprenant) : ?>
                <li><span><?= htmlspecialchars($tob_apprenant['nom_prenom']) ?></span><strong><?= htmlspecialchars($tob_apprenant['note']) ?></strong></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="card">
        <h2>Présentations par catégorie</h2>
        <ul class="list">
            <?php foreach ($categories as $categorie) : ?>
                <li><span><?= htmlspecialchars($categorie['categorie']) ?></span><strong><?= htmlspecialchars($categorie['nb_categorie']) ?></strong></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="card">
        <h2>Sujets jamais présentés</h2>
        <ul class="list">
            <li><span>TypeScript : les bases</span><span class="badge badge-amber">Moyen</span></li>
            <li><span>Accessibilité web</span><span class="badge badge-green">Facile</span></li>
        </ul>
    </section>

    <section class="card">
        <h2>Apprenants sans présentation</h2>
        <ul class="list">
            <li><span>Anas Bennani</span><span class="badge badge-red">0 présentation</span></li>
        </ul>
    </section>
</div>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
