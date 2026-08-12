<?php
declare(strict_types=1);
require_once 'includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$pdo = getDB();

$idTache    = intOrNull($_POST['id_tache'] ?? null);
$blocTodo   = $_POST['bloc_todo'] ?? '';
$codeSource = trim((string) ($_POST['code_source'] ?? ''));
$libelle    = trim((string) ($_POST['libelle'] ?? ''));
$commentaire = trim((string) ($_POST['commentaire'] ?? ''));

if ($idTache === null) {
    header('Location: index.php');
    exit;
}

$erreurs = [];
if (!in_array($blocTodo, ['ToDoA', 'ToDoB'], true)) {
    $erreurs[] = 'Bloc invalide.';
}
if ($codeSource === '' || $libelle === '') {
    $erreurs[] = 'Le code et le libellé de la sous-tâche sont obligatoires.';
}

// Vérifie que la tâche parente existe bien (évite une sous-tâche orpheline)
$verif = $pdo->prepare('SELECT 1 FROM taches WHERE id_tache = ?');
$verif->execute([$idTache]);
if ($verif->fetchColumn() === false) {
    $erreurs[] = 'Tâche parente introuvable.';
}

if (empty($erreurs)) {
    $ordre = $pdo->prepare('SELECT COALESCE(MAX(ordre_affichage), 0) + 1 FROM sous_taches WHERE id_tache = ? AND bloc_todo = ?');
    $ordre->execute([$idTache, $blocTodo]);
    $prochainOrdre = (int) $ordre->fetchColumn();

    $stmt = $pdo->prepare(
        'INSERT INTO sous_taches (id_tache, code_source, bloc_todo, libelle, commentaire, ordre_affichage, est_terminee)
         VALUES (?, ?, ?, ?, ?, ?, 0)'
    );
    $stmt->execute([$idTache, $codeSource, $blocTodo, $libelle, $commentaire ?: null, $prochainOrdre]);

    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Sous-tâche ajoutée.'];
} else {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => implode(' ', $erreurs)];
}

header('Location: task.php?id=' . $idTache);
exit;
