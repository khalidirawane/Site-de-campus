<?php if (utilisateurConnecte() === null): ?>
    <p><a href="connexion.php">Connectez-vous</a> pour ajouter ce livre à vos favoris.</p>
<?php else: ?>
    <?php $favori = estFavori($pdo, utilisateurConnecte()["id"], $livre["id"]); ?>
    <form method="post" action="favori.php">
        <?= champCsrf() ?>
        <input type="hidden" name="livre_id" value="<?= $livre["id"] ?>">
        <input type="hidden" name="action" value="<?= $favori ? "retirer" : "ajouter" ?>">
        <button type="submit"><?= $favori ? "★ Retirer des favoris" : "☆ Ajouter aux favoris" ?></button>
    </form>
<?php endif; ?>