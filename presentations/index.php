<?php
require_once '../config/database.php';

$requete = $pdo->query("select p.id, p.date_presentation, a.nom_prenom, s.titre, p.note, p.feedback from presentations as p 
left join apprenants as a on a.id = p.apprenant_id 
left join sujets as s on s.id = p.sujet_id ORDER BY p.date_presentation DESC");

$presentations = $requete->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Présentations · VeilleHub</title>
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
        <h1>Présentations</h1>
        <p class="subtitle">Qui présente quelle veille, quand, et avec quelle note.</p>
    </div>
    <a class="btn" href="./create.php">+ Planifier une présentation</a>
</div>

<!-- Message de succès -->
<!-- <div class="alert alert-success">La présentation a bien été enregistrée.</div> -->

<!-- Tableau des présentations -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Apprenant</th>
                <th>Sujet</th>
                <th>Note</th>
                <th>Feedback</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($presentations as $presentation) :?>
            <tr>
                <td><?= htmlspecialchars($presentation['date_presentation']) ?></td>
                <td><?= htmlspecialchars($presentation['nom_prenom']) ?></td>
                <td><?= htmlspecialchars($presentation['titre']) ?></td>
                <td>
                    <?php if ($presentation['note'] === NULL) : ?>
                        <span class="badge badge-amber">Pas encore notée</span>
                    <?php else : ?>
                        <span class="badge badge-success">
                            <?= htmlspecialchars($presentation['note']) ?>
                        </span>
                    <?php endif; ?>
                </td>
                <?php if ($presentation['note'] === NULL) : ?>
                        <td class="empty">____</td>
                    <?php else : ?>
                        <td class="empty"><?= htmlspecialchars($presentation['feedback']) ?></td>
                    <?php endif; ?>
                
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="../presentations/edit.php?id=<?= $presentation['id'] ?>">Noter</a>
                    <form method="post" action="delete.php">
                        <input type="hidden" name="id" value="<?= $presentation['id'] ?>">
                        <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>

            <?php endforeach; ?>
            
        </tbody>
    </table>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
