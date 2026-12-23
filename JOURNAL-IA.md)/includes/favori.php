<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/requetes.php';

exigerConnexion();

$titrePage = "Mes favoris";
$favoris = favorisUtilisateur($pdo, utilisateurConnecte()["id"]);

require __DIR__ . '/includes/header.php';
?>

<h2>Mes favoris (<?= count($favoris) ?>)</h2>

<?php if (empty($favoris)): ?>
    <p>Vous n'avez encore aucun favori. <a href="catalogue.php">Parcourir le catalogue</a></p>
<?php else: ?>
    <table>
        <thead>
            <tr><th>Titre</th><th>Auteur</th><th>Catégorie</th><th>Prix</th><th>Ajouté le</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($favoris as $livre): ?>
            <tr>
                <td><a href="livre.php?id=<?= $livre["id"] ?>"><?= e($livre["titre"]) ?></a></td>
                <td><?= e($livre["auteur"]) ?></td>
                <td><?= e($livre["categorie"]) ?></td>
                <td><?= formaterPrix((float) $livre["prix"]) ?></td>
                <td><?= formaterDate($livre["date_ajout"]) ?></td>
                <td>
                    <form method="post" action="favori.php" class="en-ligne">
                        <?= champCsrf() ?>
                        <input type="hidden" name="livre_id" value="<?= $livre["id"] ?>">
                        <input type="hidden" name="action" value="retirer">
                        <input type="hidden" name="retour" value="favoris">
                        <button type="submit" class="lien">Retirer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>