<?php
declare(strict_types=1); 
require_once 'includes/init.php'; 

$pdo = getDB(); 
$pageTitle = 'Liste des tâches'; 

// ── Filtres transmis en GET ──────────────────────────────────────────────
$filtreStatut = intOrNull($_GET['statut'] ?? null); 
$filtrePriorite = intOrNull($_GET['priorite'] ?? null); 
$recherche = trim($_GET['q'] ?? ''); 

$conditions = []; 
$parametres = []; 

if ($filtreStatut !== null) { 
    $conditions[] = 't.id_statut_tache = ?'; 
    $parametres[] = $filtreStatut; 
} 

if ($filtrePriorite !== null) { 
    $conditions[] = 't.id_priorite = ?'; 
    $parametres[] = $filtrePriorite; 
} 

if ($recherche !== '') { 
    $conditions[] = '(t.libelle LIKE ? OR t.description LIKE ?)'; 
    $parametres[] = "%$recherche%"; 
    $parametres[] = "%$recherche%"; 
} 

$whereSQL = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : ''; 

$sql = "SELECT t.id_tache, t.libelle, t.date_modification, c.nom_affichage AS collaborateur, p.id_priorite, p.libelle AS priorite, s.est_terminal, s.libelle AS statut, m.libelle AS matiere 
        FROM taches t 
        JOIN collaborateurs c ON c.id_collaborateur = t.id_collaborateur 
        JOIN priorites p ON p.id_priorite = t.id_priorite 
        JOIN statuts_tache s ON s.id_statut_tache = t.id_statut_tache 
        JOIN matieres m ON m.id_matiere = t.id_matiere 
        $whereSQL 
        ORDER BY t.date_modification DESC"; 

$stmt = $pdo->prepare($sql); 
$stmt->execute($parametres); 
$taches = $stmt->fetchAll(); 

$statuts = $pdo->query('SELECT * FROM statuts_tache ORDER BY ordre_affichage')->fetchAll(); 
$priorites = $pdo->query('SELECT * FROM priorites ORDER BY ordre_affichage')->fetchAll(); 

require 'includes/header.php'; 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Mes Tâches</h1>
    <a href="create.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Nouvelle tâche</a>
</div>

<!-- Formulaire de recherche et filtres -->
<form method="GET" class="card card-body mb-4">
    <div class="row g-3">
        <div class="col-md-4">
            <input type="text" name="q" class="form-control" placeholder="Rechercher..." value="<?= e($recherche) ?>">
        </div>
        <div class="col-md-3">
            <select name="statut" class="form-select">
                <option value="">Tous les statuts</option>
                <?php foreach ($statuts as $s): ?>
                    <option value="<?= $s['id_statut_tache'] ?>" <?= $filtreStatut === (int)$s['id_statut_tache'] ? 'selected' : '' ?>>
                        <?= e($s['libelle']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <select name="priorite" class="form-select">
                <option value="">Toutes les priorités</option>
                <?php foreach ($priorites as $p): ?>
                    <option value="<?= $p['id_priorite'] ?>" <?= $filtrePriorite === (int)$p['id_priorite'] ? 'selected' : '' ?>>
                        <?= e($p['libelle']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel"></i> Filtrer</button>
            <a href="index.php" class="btn btn-outline-secondary" title="Réinitialiser"><i class="bi bi-x-lg"></i></a>
        </div>
    </div>
</form>

<!-- Tableau d'affichage des tâches -->
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tâche</th>
                    <th>Matière</th>
                    <th>Collaborateur</th>
                    <th>Priorité</th>
                    <th>Statut</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($taches)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Aucune tâche trouvée.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($taches as $t): ?>
                        <tr>
                            <td>
                                <strong><a href="task.php?id=<?= $t['id_tache'] ?>" class="text-decoration-none text-dark"><?= e($t['libelle']) ?></a></strong>
                            </td>
                            <td><span class="badge bg-secondary"><?= e($t['matiere']) ?></span></td>
                            <td><?= e($t['collaborateur']) ?></td>
                            <td><span class="badge bg-info text-dark"><?= e($t['priorite']) ?></span></td>
                            <td>
                                <span class="badge <?= $t['est_terminal'] ? 'bg-success' : 'bg-warning text-dark' ?>">
                                    <?= e($t['statut']) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="edit.php?id=<?= $t['id_tache'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <a href="delete.php?id=<?= $t['id_tache'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer cette tâche ?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
