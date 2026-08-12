<?php
declare(strict_types=1);
require_once 'includes/init.php';

$pdo = getDB();

$idTache = intOrNull($_GET['id'] ?? null);
if ($idTache === null) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Identifiant de tâche invalide.'];
    header('Location: index.php');
    exit;
}

// ── Tâche + jointures vers les tables de référence ─────────────────────────
$sql = 'SELECT t.*,
               c.nom_affichage AS collaborateur,
               p.libelle AS priorite,
               s.libelle AS statut, s.est_terminal,
               m.libelle AS matiere,
               nc.libelle AS competence, nd.libelle AS difficulte
        FROM taches t
        JOIN collaborateurs  c  ON c.id_collaborateur = t.id_collaborateur
        JOIN priorites       p  ON p.id_priorite = t.id_priorite
        JOIN statuts_tache   s  ON s.id_statut_tache = t.id_statut_tache
        JOIN matieres        m  ON m.id_matiere = t.id_matiere
        JOIN niveaux_competence nc ON nc.id_niveau_competence = t.id_niveau_competence_requis
        JOIN niveaux_difficulte nd ON nd.id_niveau_difficulte = t.id_niveau_difficulte
        WHERE t.id_tache = ?';

$stmt = $pdo->prepare($sql);
$stmt->execute([$idTache]);
$tache = $stmt->fetch();

if ($tache === false) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Cette tâche n\'existe pas.'];
    header('Location: index.php');
    exit;
}

$pageTitle = $tache['libelle'];

// ── Sous-tâches, regroupées par bloc fonctionnel ───────────────────────────
$stmt = $pdo->prepare('SELECT * FROM sous_taches WHERE id_tache = ? ORDER BY bloc_todo, ordre_affichage');
$stmt->execute([$idTache]);
$sousTaches = $stmt->fetchAll();

// ── Ressources (many-to-many via taches_ressources), avec leur sous-type ──
$sql = 'SELECT r.id_ressource, r.titre, r.type_ressource,
               rl.url,
               rf.nom_original, rf.chemin_stockage, rf.type_mime
        FROM taches_ressources tr
        JOIN ressources r ON r.id_ressource = tr.id_ressource
        LEFT JOIN ressources_liens    rl ON rl.id_ressource = r.id_ressource
        LEFT JOIN ressources_fichiers rf ON rf.id_ressource = r.id_ressource
        WHERE tr.id_tache = ?
        ORDER BY tr.ordre_affichage';
$stmt = $pdo->prepare($sql);
$stmt->execute([$idTache]);
$ressources = $stmt->fetchAll();

require 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h3 mb-1"><?= e($tache['libelle']) ?></h1>
        <span class="badge bg-<?= prioriteColor((int) $tache['id_priorite']) ?>"><?= e($tache['priorite']) ?></span>
        <span class="badge bg-<?= statutColor((bool) $tache['est_terminal']) ?>"><?= e($tache['statut']) ?></span>
        <span class="badge bg-secondary"><?= e($tache['matiere']) ?></span>
    </div>
    <div>
        <a href="edit.php?id=<?= $idTache ?>" class="btn btn-outline-primary"><i class="bi bi-pencil"></i> Modifier</a>
        <a href="index.php" class="btn btn-outline-secondary">Retour</a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <p><?= nl2br(e($tache['description'])) ?: '<span class="text-muted">Aucune description.</span>' ?></p>
        <dl class="row mb-0 small text-muted">
            <dt class="col-sm-3">Collaborateur</dt><dd class="col-sm-9"><?= e($tache['collaborateur']) ?></dd>
            <dt class="col-sm-3">Difficulté / Compétence</dt>
            <dd class="col-sm-9"><?= e($tache['difficulte']) ?> / <?= e($tache['competence']) ?></dd>
            <dt class="col-sm-3">Créée le</dt><dd class="col-sm-9"><?= date('d/m/Y H:i', strtotime($tache['date_creation'])) ?></dd>
            <dt class="col-sm-3">Modifiée le</dt><dd class="col-sm-9"><?= date('d/m/Y H:i', strtotime($tache['date_modification'])) ?></dd>
        </dl>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <h2 class="h5">Sous-tâches</h2>
        <?php if (empty($sousTaches)): ?>
            <p class="text-muted">Aucune sous-tâche.</p>
        <?php else: ?>
            <ul class="list-group mb-3">
                <?php foreach ($sousTaches as $st): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <form method="post" action="sous_tache_toggle.php" class="d-flex align-items-center gap-2 flex-grow-1 mb-0">
                            <input type="hidden" name="id_sous_tache" value="<?= (int) $st['id_sous_tache'] ?>">
                            <input type="hidden" name="id_tache" value="<?= $idTache ?>">
                            <button type="submit" class="btn btn-sm btn-link p-0 border-0" title="Marquer comme <?= $st['est_terminee'] ? 'non terminée' : 'terminée' ?>">
                                <i class="bi <?= $st['est_terminee'] ? 'bi-check-circle-fill text-success' : 'bi-circle text-muted' ?>"></i>
                            </button>
                            <span class="<?= $st['est_terminee'] ? 'text-decoration-line-through text-muted' : '' ?>">
                                <span class="badge bg-light text-dark border"><?= e($st['bloc_todo']) ?> · <?= e($st['code_source']) ?></span>
                                <?= e($st['libelle']) ?>
                            </span>
                        </form>
                        <form method="post" action="sous_tache_delete.php" class="mb-0" onsubmit="return confirm('Supprimer cette sous-tâche ?')">
                            <input type="hidden" name="id_sous_tache" value="<?= (int) $st['id_sous_tache'] ?>">
                            <input type="hidden" name="id_tache" value="<?= $idTache ?>">
                            <button class="btn btn-sm btn-outline-danger border-0" title="Supprimer"><i class="bi bi-trash"></i></button>
                        </form>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post" action="sous_tache_add.php" class="card card-body">
            <input type="hidden" name="id_tache" value="<?= $idTache ?>">
            <div class="row g-2">
                <div class="col-4">
                    <select name="bloc_todo" class="form-select form-select-sm" required>
                        <option value="ToDoA">ToDoA</option>
                        <option value="ToDoB">ToDoB</option>
                    </select>
                </div>
                <div class="col-8">
                    <input type="text" name="code_source" class="form-control form-control-sm" placeholder="Code (ex: A3)" required maxlength="20">
                </div>
                <div class="col-12">
                    <input type="text" name="libelle" class="form-control form-control-sm" placeholder="Libellé de la sous-tâche" required>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-sm btn-primary w-100"><i class="bi bi-plus-lg"></i> Ajouter une sous-tâche</button>
                </div>
            </div>
        </form>
    </div>

    <div class="col-md-6 mb-4">
        <h2 class="h5">Ressources</h2>
        <?php if (empty($ressources)): ?>
            <p class="text-muted">Aucune ressource.</p>
        <?php else: ?>
            <ul class="list-group mb-3">
                <?php foreach ($ressources as $r): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>
                            <?php if ($r['type_ressource'] === 'lien'): ?>
                                <i class="bi bi-link-45deg"></i>
                                <a href="<?= e($r['url']) ?>" target="_blank" rel="noopener"><?= e($r['titre']) ?></a>
                            <?php else: ?>
                                <i class="bi bi-file-earmark"></i>
                                <a href="uploads/<?= e($r['chemin_stockage'] ?? '') ?>" target="_blank" rel="noopener"><?= e($r['titre']) ?></a>
                                <span class="text-muted small">(<?= e($r['nom_original']) ?>)</span>
                            <?php endif; ?>
                        </span>
                        <form method="post" action="ressource_delete.php" class="mb-0" onsubmit="return confirm('Supprimer cette ressource ?')">
                            <input type="hidden" name="id_ressource" value="<?= (int) $r['id_ressource'] ?>">
                            <input type="hidden" name="id_tache" value="<?= $idTache ?>">
                            <button class="btn btn-sm btn-outline-danger border-0" title="Supprimer"><i class="bi bi-trash"></i></button>
                        </form>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post" action="ressource_add.php" enctype="multipart/form-data" class="card card-body">
            <input type="hidden" name="id_tache" value="<?= $idTache ?>">
            <div class="mb-2">
                <input type="text" name="titre" class="form-control form-control-sm" placeholder="Titre de la ressource" required>
            </div>
            <div class="mb-2">
                <label class="form-label small mb-1">Un lien</label>
                <input type="url" name="url" class="form-control form-control-sm" placeholder="https://...">
            </div>
            <div class="mb-2">
                <label class="form-label small mb-1">— ou — un fichier</label>
                <input type="file" name="fichier" class="form-control form-control-sm">
                <div class="form-text">pdf, png, jpg, gif, txt, doc(x), xls(x), zip — 5 Mo max.</div>
            </div>
            <button type="submit" class="btn btn-sm btn-primary w-100"><i class="bi bi-plus-lg"></i> Ajouter une ressource</button>
        </form>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
