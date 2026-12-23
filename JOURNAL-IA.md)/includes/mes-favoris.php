<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/bdd.php';
require_once __DIR__ . '/includes/requetes.php';

exigerConnexion();
$utilisateurId = (int) utilisateurConnecte()['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifierCsrf($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Jeton CSRF invalide.');
    }

    $livreId = filter_input(INPUT_POST, 'livre_id', FILTER_VALIDATE_INT);
    if ($livreId && $livreId > 0) {
        retirerFavori($pdo, $utilisateurId, $livreId);
        $_SESSION['flash'] = 'Livre retiré de vos favoris.';
    }

    header('Location: mes-favoris.php');
    exit;
}

$messageFlash = '';
if (!empty($_SESSION['flash'])) {
    $messageFlash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}

$favoris = listerFavorisUtilisateur($pdo, $utilisateurId);
?>

<h1>Mes favoris</h1>

<?php if ($messageFlash !== ''): ?>
    <p class="flash"><?= e($messageFlash) ?></p>
<?php endif; ?>

<?php if (empty($favoris)): ?>
    <p>Vous n'avez aucun livre dans vos favoris pour le moment.</p>
<?php else: ?>
    <ul>
        <?php foreach ($favoris as $livre): ?>
            <li>
                <a href="livre.php?id=<?= (int) $livre['id'] ?>"><?= e($livre['titre']) ?></a>
                — <?= e($livre['auteur']) ?>
                <form method="post" action="mes-favoris.php" style="display:inline;">
                    <?= champCsrf() ?>
                    <input type="hidden" name="livre_id" value="<?= (int) $livre['id'] ?>">
                    <button type="submit">Retirer des favoris</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
