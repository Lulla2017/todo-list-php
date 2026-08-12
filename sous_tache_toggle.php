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

// La sous-tâche doit appartenir à la tâche indiquée dans l'URL de retour
$stmt = $pdo->prepare('UPDATE sous_taches SET est_terminee = NOT est_terminee WHERE id_sous_tache = ? AND id_tache = ?');
$stmt->execute([$idSousTache, $idTache]);

header('Location: task.php?id=' . $idTache);
exit;
