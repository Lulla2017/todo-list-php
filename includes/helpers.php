<?php
/**
 * Échappe une chaîne pour un affichage HTML sûr (protection XSS).
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Couleur de badge Bootstrap selon l'identifiant de priorité.
 * 1 = Important, 2 = Haut, 3 = Moyen, 4 = Bas, 5 = Non important
 */
function prioriteColor(int $idPriorite): string
{
    return match ($idPriorite) {
        1, 2    => 'danger',
        3       => 'warning',
        4       => 'info',
        default => 'secondary',
    };
}

/**
 * Couleur de badge Bootstrap selon qu'un statut est terminal ou non.
 */
function statutColor(bool $estTerminal): string
{
    return $estTerminal ? 'success' : 'primary';
}

/**
 * Récupère et force un identifiant GET/POST en entier positif.
 * Retourne null si absent ou invalide (utile pour valider les id_tache, etc.).
 */
function intOrNull($value): ?int
{
    if ($value === null || $value === '') {
        return null;
    }
    $n = filter_var($value, FILTER_VALIDATE_INT);
    return ($n !== false && $n > 0) ? $n : null;
}

/**
 * Génère un nom de fichier unique et sûr pour le stockage sur disque,
 * en conservant l'extension d'origine (en minuscules).
 */
function nomFichierStockage(string $nomOriginal): string
{
    $extension = strtolower(pathinfo($nomOriginal, PATHINFO_EXTENSION));
    $extension = preg_replace('/[^a-z0-9]/', '', $extension);
    $suffixe = $extension !== '' ? '.' . $extension : '';
    return bin2hex(random_bytes(16)) . $suffixe;
}

/** Extensions de fichiers autorisées pour les ressources. */
const EXTENSIONS_AUTORISEES = ['pdf', 'png', 'jpg', 'jpeg', 'gif', 'txt', 'doc', 'docx', 'xls', 'xlsx', 'zip'];
