<?php
declare(strict_types=1);
require_once 'includes/init.php';

// On n'accepte la suppression qu'en POST (jamais via un simple lien GET),
// pour éviter qu'un robot ou un rafraîchissement de page ne supprime des données.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$pdo = getDB();
$idTache = intOrNull($_POST['id'] ?? null);

if ($idTache === null) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Identifiant de tâche invalide.'];
    header('Location: index.php');
    exit;
}

// ON DELETE CASCADE côté SQL supprime automatiquement les sous_taches
// et les lignes taches_ressources associées à cette tâche.
$stmt = $pdo->prepare('DELETE FROM taches WHERE id_tache = ?');
$stmt->execute([$idTache]);

$_SESSION['flash'] = $stmt->rowCount() > 0
    ? ['type' => 'success', 'message' => 'Tâche supprimée.']
    : ['type' => 'warning', 'message' => 'Cette tâche n\'existait plus.'];

header('Location: index.php');
exit;
