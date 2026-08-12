<?php
declare(strict_types=1);
require_once 'includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$pdo = getDB();

$idTache = intOrNull($_POST['id_tache'] ?? null);
$titre   = trim((string) ($_POST['titre'] ?? ''));
$url     = trim((string) ($_POST['url'] ?? ''));
$fichierEnvoye = isset($_FILES['fichier']) && $_FILES['fichier']['error'] !== UPLOAD_ERR_NO_FILE;

if ($idTache === null) {
    header('Location: index.php');
    exit;
}

$erreurs = [];
if ($titre === '') {
    $erreurs[] = 'Le titre de la ressource est obligatoire.';
}
if ($url === '' && !$fichierEnvoye) {
    $erreurs[] = 'Fournis soit une URL, soit un fichier.';
}
if ($url !== '' && $fichierEnvoye) {
    $erreurs[] = 'Choisis soit un lien, soit un fichier, pas les deux.';
}
if ($url !== '' && filter_var($url, FILTER_VALIDATE_URL) === false) {
    $erreurs[] = 'URL invalide.';
}

$cheminStockage = null;
$nomOriginal = null;
$typeMime = null;

if ($fichierEnvoye && empty($erreurs)) {
    if ($_FILES['fichier']['error'] !== UPLOAD_ERR_OK) {
        $erreurs[] = 'Échec de l\'envoi du fichier.';
    } else {
        $nomOriginal = basename($_FILES['fichier']['name']);
        $extension = strtolower(pathinfo($nomOriginal, PATHINFO_EXTENSION));

        if (!in_array($extension, EXTENSIONS_AUTORISEES, true)) {
            $erreurs[] = 'Extension de fichier non autorisée (' . implode(', ', EXTENSIONS_AUTORISEES) . ').';
        } elseif ($_FILES['fichier']['size'] > 5 * 1024 * 1024) {
            $erreurs[] = 'Le fichier dépasse la taille maximale (5 Mo).';
        } else {
            $cheminStockage = nomFichierStockage($nomOriginal);
            $destination = __DIR__ . '/uploads/' . $cheminStockage;

            if (!move_uploaded_file($_FILES['fichier']['tmp_name'], $destination)) {
                $erreurs[] = 'Impossible d\'enregistrer le fichier sur le serveur.';
            } else {
                $typeMime = mime_content_type($destination) ?: 'application/octet-stream';
            }
        }
    }
}

if (empty($erreurs)) {
    $pdo->beginTransaction();
    try {
        $type = $fichierEnvoye ? 'fichier' : 'lien';

        $stmt = $pdo->prepare('INSERT INTO ressources (titre, type_ressource) VALUES (?, ?)');
        $stmt->execute([$titre, $type]);
        $idRessource = (int) $pdo->lastInsertId();

        if ($type === 'lien') {
            $stmt = $pdo->prepare('INSERT INTO ressources_liens (id_ressource, url) VALUES (?, ?)');
            $stmt->execute([$idRessource, $url]);
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO ressources_fichiers (id_ressource, nom_original, chemin_stockage, type_mime) VALUES (?, ?, ?, ?)'
            );
            $stmt->execute([$idRessource, $nomOriginal, $cheminStockage, $typeMime]);
        }

        $ordre = $pdo->prepare('SELECT COALESCE(MAX(ordre_affichage), 0) + 1 FROM taches_ressources WHERE id_tache = ?');
        $ordre->execute([$idTache]);
        $prochainOrdre = (int) $ordre->fetchColumn();

        $stmt = $pdo->prepare('INSERT INTO taches_ressources (id_tache, id_ressource, ordre_affichage) VALUES (?, ?, ?)');
        $stmt->execute([$idTache, $idRessource, $prochainOrdre]);

        $pdo->commit();
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Ressource ajoutée.'];
    } catch (Throwable $e) {
        $pdo->rollBack();
        // En cas d'échec après un upload réussi, on nettoie le fichier orphelin sur disque
        if ($cheminStockage !== null) {
            @unlink(__DIR__ . '/uploads/' . $cheminStockage);
        }
        $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Erreur lors de l\'enregistrement de la ressource.'];
    }
} else {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => implode(' ', $erreurs)];
}

header('Location: task.php?id=' . $idTache);
exit;
