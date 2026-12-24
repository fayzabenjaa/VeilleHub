<?php
require_once '../config/database.php';

$requete = $pdo->query("select s.id, s.titre, s.categorie, s.difficulte, f.nom
from sujets as s
inner join formateurs as f on f.id = s.formateur_id;");

$sujets = $requete->fetchAll();


?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sujets · VeilleHub</title>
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
        <h1>Sujets de veille</h1>
        <p class="subtitle">Les sujets proposés par l'équipe pédagogique.</p>
    </div>
    <a class="btn" href="./create.php">+ Ajouter un sujet</a>
</div>

<!-- Message de succès -->
<?php if(isset($_GET['success'])){
    echo '<div class="alert alert-success">Le sujet a bien été enregistré.</div>';
}
?>

<!-- Message d'erreur -->
<?php if(isset($_GET['error']) && $_GET['error'] === 'presented'){
    echo '<div class="alert alert-error">Ce sujet a déjà été présenté : il ne peut pas être supprimé.</div>';
}
?>

<!-- Tableau des sujets -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Titre</th>
                <th>Catégorie</th>
                <th>Difficulté</th>
                <th>Proposé par</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($sujets as $sujet) :?>
            <tr>
                <td><?= htmlspecialchars($sujet['titre']) ?></td>
                <td><span class="badge"><?= htmlspecialchars($sujet['categorie'])?></span></td>
                <td><span class="badge badge-green"><?= htmlspecialchars($sujet['difficulte'])?></span></td>
                <td><?= htmlspecialchars($sujet['nom'])?></td>
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="edit.php?id=<?= $sujet['id'] ?>">Modifier</a>
                    <form method="post" action="delete.php">
                        <input type="hidden" name="id" value="<?= $sujet['id'] ?>">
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




