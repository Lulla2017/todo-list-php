<?php
declare(strict_types=1);
require_once 'includes/init.php';

$pdo = getDB();
$pageTitle = 'Nouvelle tâche';
$erreurs = [];

// ── Données de référence pour les listes déroulantes ───────────────────────
$collaborateurs  = $pdo->query('SELECT * FROM collaborateurs ORDER BY nom_affichage')->fetchAll();
$priorites       = $pdo->query('SELECT * FROM priorites ORDER BY ordre_affichage')->fetchAll();
$statuts         = $pdo->query('SELECT * FROM statuts_tache ORDER BY ordre_affichage')->fetchAll();
$matieres        = $pdo->query('SELECT * FROM matieres ORDER BY libelle')->fetchAll();
$difficultes     = $pdo->query('SELECT * FROM niveaux_difficulte ORDER BY ordre_niveau')->fetchAll();
$competences     = $pdo->query('SELECT * FROM niveaux_competence ORDER BY ordre_niveau')->fetchAll();

// Couples (difficulté, compétence) valides -> transmis au JS pour filtrer le second select
$couplesValides = $pdo->query('SELECT id_niveau_difficulte, id_niveau_competence FROM niveaux_difficulte_competence')->fetchAll();

// Valeurs soumises (pour ré-afficher le formulaire en cas d'erreur)
$valeurs = [
    'libelle'          => '',
    'description'      => '',
    'id_collaborateur' => $collaborateurs[0]['id_collaborateur'] ?? '',
    'id_priorite'      => '',
    'id_statut_tache'  => '',
    'id_matiere'       => '',
    'id_niveau_difficulte'       => '',
    'id_niveau_competence_requis' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($valeurs as $champ => $default) {
        $valeurs[$champ] = trim((string) ($_POST[$champ] ?? ''));
    }

    // ── Validation serveur ──────────────────────────────────────────────
    if ($valeurs['libelle'] === '') {
        $erreurs[] = 'Le libellé est obligatoire.';
    }
    if (intOrNull($valeurs['id_collaborateur']) === null) {
        $erreurs[] = 'Le collaborateur est obligatoire.';
    }
    if (intOrNull($valeurs['id_priorite']) === null) {
        $erreurs[] = 'La priorité est obligatoire.';
    }
    if (intOrNull($valeurs['id_statut_tache']) === null) {
        $erreurs[] = 'Le statut est obligatoire.';
    }
    if (intOrNull($valeurs['id_matiere']) === null) {
        $erreurs[] = 'La matière est obligatoire.';
    }

    $idDifficulte = intOrNull($valeurs['id_niveau_difficulte']);
    $idCompetence = intOrNull($valeurs['id_niveau_competence_requis']);
    if ($idDifficulte === null || $idCompetence === null) {
        $erreurs[] = 'Le couple difficulté / compétence est obligatoire.';
    } else {
        // Vérifie que le couple choisi existe bien dans la table de compatibilité (règle métier)
        $verif = $pdo->prepare(
            'SELECT 1 FROM niveaux_difficulte_competence WHERE id_niveau_difficulte = ? AND id_niveau_competence = ?'
        );
        $verif->execute([$idDifficulte, $idCompetence]);
        if ($verif->fetchColumn() === false) {
            $erreurs[] = 'Ce couple difficulté / compétence n\'est pas autorisé.';
        }
    }

    if (empty($erreurs)) {
        $sql = 'INSERT INTO taches
                    (libelle, description, date_creation, date_modification,
                     id_collaborateur, id_priorite, id_statut_tache, id_matiere,
                     id_niveau_competence_requis, id_niveau_difficulte)
                VALUES (?, ?, NOW(), NOW(), ?, ?, ?, ?, ?, ?)';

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
        ]);

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Tâche créée avec succès.'];
        header('Location: index.php');
        exit;
    }
}

require 'includes/header.php';
?>

<h1 class="h3 mb-4">Nouvelle tâche</h1>

<?php if (!empty($erreurs)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($erreurs as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" class="card card-body">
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
                <option value="">-- Choisir --</option>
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
                <option value="">-- Choisir --</option>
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
                <option value="">-- Choisir --</option>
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
                <option value="">-- Choisir --</option>
                <?php foreach ($difficultes as $d): ?>
                    <option value="<?= $d['id_niveau_difficulte'] ?>" <?= $valeurs['id_niveau_difficulte'] == $d['id_niveau_difficulte'] ? 'selected' : '' ?>>
                        <?= e($d['libelle']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Niveau de compétence requis</label>
            <select name="id_niveau_competence_requis" id="sel-competence" class="form-select" required>
                <option value="">-- Choisir une difficulté d'abord --</option>
            </select>
            <div class="form-text">La liste se filtre automatiquement selon les couples autorisés.</div>
        </div>
    </div>

    <div class="mt-4">
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Créer la tâche</button>
        <a href="index.php" class="btn btn-outline-secondary">Annuler</a>
    </div>
</form>

<script>
// Couples (difficulté, compétence) validés par la BDD, transmis depuis PHP
const couples = <?= json_encode($couplesValides) ?>;
const competencesToutes = <?= json_encode($competences) ?>;
const competenceSelectionnee = <?= json_encode($valeurs['id_niveau_competence_requis']) ?>;

const selDifficulte = document.getElementById('sel-difficulte');
const selCompetence = document.getElementById('sel-competence');

function majCompetences() {
    const idDiff = selDifficulte.value;
    selCompetence.innerHTML = '';

    if (!idDiff) {
        selCompetence.innerHTML = '<option value="">-- Choisir une difficulté d\'abord --</option>';
        return;
    }

    const idsAutorises = couples
        .filter(c => String(c.id_niveau_difficulte) === String(idDiff))
        .map(c => String(c.id_niveau_competence));

    const optionVide = document.createElement('option');
    optionVide.value = '';
    optionVide.textContent = '-- Choisir --';
    selCompetence.appendChild(optionVide);

    competencesToutes
        .filter(c => idsAutorises.includes(String(c.id_niveau_competence)))
        .forEach(c => {
            const opt = document.createElement('option');
            opt.value = c.id_niveau_competence;
            opt.textContent = c.libelle;
            if (String(c.id_niveau_competence) === String(competenceSelectionnee)) {
                opt.selected = true;
            }
            selCompetence.appendChild(opt);
        });
}

selDifficulte.addEventListener('change', majCompetences);
if (selDifficulte.value) majCompetences();
</script>

<?php require 'includes/footer.php'; ?>
