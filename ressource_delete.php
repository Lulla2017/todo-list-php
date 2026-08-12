<?php
declare(strict_types=1);
require_once 'includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$pdo = getDB();

$idRessource = intOrNull($_POST['id_ressource'] ?? null);
$idTache     = intOrNull($_POST['id_tache'] ?? null);

if ($idRessource === null || $idTache === null) {
    header('Location: index.php');
    exit;
}

// Si c'est un fichier, on récupère son chemin sur disque avant suppression en BDD
$stmt = $pdo->prepare('SELECT chemin_stockage FROM ressources_fichiers WHERE id_ressource = ?');
$stmt->execute([$idRessource]);
$cheminStockage = $stmt->fetchColumn();

// ON DELETE CASCADE (ressources -> ressources_liens/fichiers, taches_ressources) nettoie le reste
$stmt = $pdo->prepare('DELETE FROM ressources WHERE id_ressource = ?');
$stmt->execute([$idRessource]);

if ($cheminStockage) {
    @unlink(__DIR__ . '/uploads/' . $cheminStockage);
}

$_SESSION['flash'] = ['type' => 'success', 'message' => 'Ressource supprimée.'];
header('Location: task.php?id=' . $idTache);
exit;
