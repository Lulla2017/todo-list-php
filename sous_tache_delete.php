<?php
declare(strict_types=1);
require_once 'includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$pdo = getDB();

$idSousTache = intOrNull($_POST['id_sous_tache'] ?? null);
$idTache     = intOrNull($_POST['id_tache'] ?? null);

if ($idSousTache === null || $idTache === null) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('DELETE FROM sous_taches WHERE id_sous_tache = ? AND id_tache = ?');
$stmt->execute([$idSousTache, $idTache]);

$_SESSION['flash'] = ['type' => 'success', 'message' => 'Sous-tâche supprimée.'];
header('Location: task.php?id=' . $idTache);
exit;
