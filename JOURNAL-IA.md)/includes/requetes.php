<?php

/**
 * Vérifie si un livre est déjà dans les favoris d'un utilisateur.
 */
function estEnFavori(PDO $pdo, int $utilisateurId, int $livreId): bool
{
    $sql = 'SELECT 1 FROM favoris WHERE utilisateur_id = :utilisateur_id AND livre_id = :livre_id LIMIT 1';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':utilisateur_id' => $utilisateurId,
        ':livre_id' => $livreId,
    ]);

    return (bool) $stmt->fetchColumn();
}

/**
 * Ajoute un livre aux favoris d'un utilisateur sans créer de doublon.
 */
function ajouterFavori(PDO $pdo, int $utilisateurId, int $livreId): bool
{
    $sql = 'INSERT IGNORE INTO favoris (utilisateur_id, livre_id) VALUES (:utilisateur_id, :livre_id)';
    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        ':utilisateur_id' => $utilisateurId,
        ':livre_id' => $livreId,
    ]);
}

/**
 * Retire un livre des favoris d'un utilisateur.
 */
function retirerFavori(PDO $pdo, int $utilisateurId, int $livreId): bool
{
    $sql = 'DELETE FROM favoris WHERE utilisateur_id = :utilisateur_id AND livre_id = :livre_id';
    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        ':utilisateur_id' => $utilisateurId,
        ':livre_id' => $livreId,
    ]);
}

/**
 * Récupère les livres favoris d'un utilisateur du plus récent au plus ancien.
 */
function listerFavorisUtilisateur(PDO $pdo, int $utilisateurId): array
{
    $sql = 'SELECT l.*, f.date_ajout
            FROM favoris f
            INNER JOIN livres l ON l.id = f.livre_id
            WHERE f.utilisateur_id = :utilisateur_id
            ORDER BY f.date_ajout DESC, f.id DESC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':utilisateur_id' => $utilisateurId,
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
