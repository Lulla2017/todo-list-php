<?php
declare(strict_types=1);
require_once 'includes/init.php';

$pdo = getDB();
$pageTitle = 'Modifier la tâche';

$idTache = intOrNull($_GET['id'] ?? $_POST['id_tache'] ?? null);
if ($idTache === null) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Identifiant de tâche invalide.'];
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM taches WHERE id_tache = ?');
$stmt->execute([$idTache]);
$tache = $stmt->fetch();

if ($tache === false) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Cette tâche n\'existe pas.'];
    header('Location: index.php');
    exit;
}

$collaborateurs = $pdo->query('SELECT * FROM collaborateurs ORDER BY nom_affichage')->fetchAll();
$priorites      = $pdo->query('SELECT * FROM priorites ORDER BY ordre_affichage')->fetchAll();
$statuts        = $pdo->query('SELECT * FROM statuts_tache ORDER BY ordre_affichage')->fetchAll();
$matieres       = $pdo->query('SELECT * FROM matieres ORDER BY libelle')->fetchAll();
$difficultes    = $pdo->query('SELECT * FROM niveaux_difficulte ORDER BY ordre_niveau')->fetchAll();
$competences    = $pdo->query('SELECT * FROM niveaux_competence ORDER BY ordre_niveau')->fetchAll();
$couplesValides = $pdo->query('SELECT id_niveau_difficulte, id_niveau_competence FROM niveaux_difficulte_competence')->fetchAll();

$erreurs = [];
$valeurs = $tache; // pré-remplissage avec les valeurs actuelles

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['libelle', 'description', 'id_collaborateur', 'id_priorite', 'id_statut_tache',
              'id_matiere', 'id_niveau_difficulte', 'id_niveau_competence_requis'] as $champ) {
        $valeurs[$champ] = trim((string) ($_POST[$champ] ?? ''));
    }

    if ($valeurs['libelle'] === '') {
        $erreurs[] = 'Le libellé est obligatoire.';
    }

    $idDifficulte = intOrNull($valeurs['id_niveau_difficulte']);
    $idCompetence = intOrNull($valeurs['id_niveau_competence_requis']);
    if ($idDifficulte === null || $idCompetence === null) {
        $erreurs[] = 'Le couple difficulté / compétence est obligatoire.';
    } else {
        $verif = $pdo->prepare(
            'SELECT 1 FROM niveaux_difficulte_competence WHERE id_niveau_difficulte = ? AND id_niveau_competence = ?'
        );
        $verif->execute([$idDifficulte, $idCompetence]);
        if ($verif->fetchColumn() === false) {
            $erreurs[] = 'Ce couple difficulté / compétence n\'est pas autorisé.';
        }
    }

    if (empty($erreurs)) {
        $sql = 'UPDATE taches SET
                    libelle = ?, description = ?, date_modification = NOW(),
                    id_collaborateur = ?, id_priorite = ?, id_statut_tache = ?, id_matiere = ?,
                    id_niveau_competence_requis = ?, id_niveau_difficulte = ?
                WHERE id_tache = ?';

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $valeurs['libelle'],
            $valeurs['description'],
            (int) $valeurs['id_collaborateur'],
            (int) $valeurs['id_priorite'],
            (int) $valeurs['id_statut_tache'],
            (int) $valeurs['id_matiere'],
            $idCompetence,
            $idDifficulte,
            $idTache,
        ]);

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Tâche modifiée avec succès.'];
        header('Location: task.php?id=' . $idTache);
        exit;
    }
}

require 'includes/header.php';
?>

<h1 class="h3 mb-4">Modifier la tâche #<?= $idTache ?></h1>

<?php if (!empty($erreurs)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0"><?php foreach ($erreurs as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<form method="post" class="card card-body">
    <input type="hidden" name="id_tache" value="<?= $idTache ?>">

    <div class="mb-3">
        <label class="form-label">Libellé</label>
        <input type="text" name="libelle" class="form-control" required value="<?= e($valeurs['libelle']) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3"><?= e($valeurs['description']) ?></textarea>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Collaborateur</label>
            <select name="id_collaborateur" class="form-select" required>
                <?php foreach ($collaborateurs as $c): ?>
                    <option value="<?= $c['id_collaborateur'] ?>" <?= $valeurs['id_collaborateur'] == $c['id_collaborateur'] ? 'selected' : '' ?>>
                        <?= e($c['nom_affichage']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Matière</label>
            <select name="id_matiere" class="form-select" required>
                <?php foreach ($matieres as $m): ?>
                    <option value="<?= $m['id_matiere'] ?>" <?= $valeurs['id_matiere'] == $m['id_matiere'] ? 'selected' : '' ?>>
                        <?= e($m['libelle']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Priorité</label>
            <select name="id_priorite" class="form-select" required>
                <?php foreach ($priorites as $p): ?>
                    <option value="<?= $p['id_priorite'] ?>" <?= $valeurs['id_priorite'] == $p['id_priorite'] ? 'selected' : '' ?>>
                        <?= e($p['libelle']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Statut</label>
            <select name="id_statut_tache" class="form-select" required>
                <?php foreach ($statuts as $s): ?>
                    <option value="<?= $s['id_statut_tache'] ?>" <?= $valeurs['id_statut_tache'] == $s['id_statut_tache'] ? 'selected' : '' ?>>
                        <?= e($s['libelle']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Niveau de difficulté</label>
            <select name="id_niveau_difficulte" id="sel-difficulte" class="form-select" required>
                <?php foreach ($difficultes as $d): ?>
                    <option value="<?= $d['id_niveau_difficulte'] ?>" <?= $valeurs['id_niveau_difficulte'] == $d['id_niveau_difficulte'] ? 'selected' : '' ?>>
                        <?= e($d['libelle']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Niveau de compétence requis</label>
            <select name="id_niveau_competence_requis" id="sel-competence" class="form-select" required></select>
        </div>
    </div>

    <div class="mt-4">
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Enregistrer</button>
        <a href="task.php?id=<?= $idTache ?>" class="btn btn-outline-secondary">Annuler</a>
    </div>
</form>

<script>
const couples = <?= json_encode($couplesValides) ?>;
const competencesToutes = <?= json_encode($competences) ?>;
const competenceActuelle = <?= json_encode((string) $valeurs['id_niveau_competence_requis']) ?>;

const selDifficulte = document.getElementById('sel-difficulte');
const selCompetence = document.getElementById('sel-competence');

function majCompetences() {
    const idDiff = selDifficulte.value;
    selCompetence.innerHTML = '';
    if (!idDiff) return;

    const idsAutorises = couples
        .filter(c => String(c.id_niveau_difficulte) === String(idDiff))
        .map(c => String(c.id_niveau_competence));

    competencesToutes
        .filter(c => idsAutorises.includes(String(c.id_niveau_competence)))
        .forEach(c => {
            const opt = document.createElement('option');
            opt.value = c.id_niveau_competence;
            opt.textContent = c.libelle;
            if (String(c.id_niveau_competence) === competenceActuelle) opt.selected = true;
            selCompetence.appendChild(opt);
        });
}

selDifficulte.addEventListener('change', majCompetences);
majCompetences();
</script>

<?php require 'includes/footer.php'; ?>
