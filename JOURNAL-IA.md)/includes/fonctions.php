<?php

/**
 * Raccourcit un texte à $longueur caractères au maximum, sans couper un mot,
 * et ajoute "..." s'il a été raccourci. Gère les accents.
 */
function tronquer(string $texte, int $longueur = 80): string
{
    if ($longueur <= 0) {
        return '';
    }

    $texte = trim($texte);
    if (mb_strlen($texte, 'UTF-8') <= $longueur) {
        return $texte;
    }

    // Réserve de la place pour "..." (3 caractères)
    $limiteUtile = max(1, $longueur - 3);
    $extrait = mb_substr($texte, 0, $limiteUtile, 'UTF-8');

    // Cherche le dernier espace pour ne pas couper un mot au milieu
    $dernierEspace = mb_strrpos($extrait, ' ', 0, 'UTF-8');
    if ($dernierEspace !== false && $dernierEspace > 0) {
        $extrait = mb_substr($extrait, 0, $dernierEspace, 'UTF-8');
    }

    return rtrim($extrait) . '...';
}

/**
 * Renvoie "il y a X minutes", "il y a X heures" ou "le JJ/MM/AAAA"
 * à partir d'une date SQL (AAAA-MM-JJ HH:MM:SS).
 */
function depuisQuand(string $dateSql): string
{
    $date = DateTime::createFromFormat('Y-m-d H:i:s', $dateSql);
    if ($date === false) {
        return 'Date invalide';
    }

    $maintenant = new DateTime();
    $secondes = $maintenant->getTimestamp() - $date->getTimestamp();

    if ($secondes < 0) {
        return 'À l\'instant';
    }

    $minutes = intdiv($secondes, 60);
    if ($minutes < 60) {
        $nbMinutes = max(1, $minutes);
        return 'il y a ' . $nbMinutes . ' minute' . ($nbMinutes > 1 ? 's' : '');
    }

    $heures = intdiv($secondes, 3600);
    if ($heures < 24) {
        return 'il y a ' . $heures . ' heure' . ($heures > 1 ? 's' : '');
    }

    return 'le ' . $date->format('d/m/Y');
}
