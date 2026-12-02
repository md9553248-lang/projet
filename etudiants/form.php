<?php
require '../config.php';
$root = '../'; $active = 'etudiants';
$id = (int)($_GET['id'] ?? 0);
$data = ['matricule'=>'', 'nom'=>'', 'prenom'=>'', 'date_naissance'=>'', 'email'=>'', 'filiere_id'=>'', 'niveau_id'=>''];
$erreurs = [];

$filieres = $pdo->query("SELECT id, code, nom FROM filieres ORDER BY nom")->fetchAll();
$niveaux  = $pdo->query("SELECT id, code, libelle FROM niveaux ORDER BY code")->fetchAll();

if ($id) {
    $st = $pdo->prepare("SELECT * FROM etudiants WHERE id = ?");
    $st->execute([$id]);
    $data = $st->fetch();
    if (!$data) { flash('error', 'Étudiant introuvable.'); header('Location: liste.php'); exit; }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['matricule','nom','prenom','date_naissance','email'] as $c) $data[$c] = trim($_POST[$c] ?? '');
    $data['filiere_id'] = (int)($_POST['filiere_id'] ?? 0);
    $data['niveau_id']  = (int)($_POST['niveau_id'] ?? 0);

    if ($data['matricule'] === '') $erreurs[] = "Le matricule est obligatoire.";
    if ($data['nom'] === '')       $erreurs[] = "Le nom est obligatoire.";
    if ($data['prenom'] === '')    $erreurs[] = "Le prénom est obligatoire.";
    $d = DateTime::createFromFormat('Y-m-d', $data['date_naissance']);
    if (!$d || $d->format('Y-m-d') !== $data['date_naissance'] || $d > new DateTime())
        $erreurs[] = "La date de naissance est invalide.";
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $erreurs[] = "L'adresse email est invalide.";
    if (!$data['filiere_id']) $erreurs[] = "Choisissez une filière.";
    if (!$data['niveau_id'])  $erreurs[] = "Choisissez un niveau.";

    if (!$erreurs) {
        $p = [$data['matricule'], $data['nom'], $data['prenom'], $data['date_naissance'],
              $data['email'], $data['filiere_id'], $data['niveau_id']];
        try {
            if ($id) {
                $p[] = $id;
                $pdo->prepare("UPDATE etudiants SET matricule=?, nom=?, prenom=?, date_naissance=?, email=?, filiere_id=?, niveau_id=? WHERE id=?")
                    ->execute($p);
                flash('success', 'Étudiant modifié avec succès.');
            } else {
                $pdo->prepare("INSERT INTO etudiants (matricule, nom, prenom, date_naissance, email, filiere_id, niveau_id) VALUES (?,?,?,?,?,?,?)")
                    ->execute($p);
                flash('success', 'Étudiant ajouté avec succès.');
            }
            header('Location: liste.php'); exit;
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? 0) == 1062) {
                $erreurs[] = strpos($e->getMessage(), 'uq_email') !== false
                    ? "Cette adresse email est déjà utilisée." : "Ce matricule existe déjà.";
            } else {
                $erreurs[] = "Erreur : " . $e->getMessage();
            }
        }
    }
}
$titre = $id ? 'Modifier un étudiant' : 'Ajouter un étudiant';
include '../includes/header.php';
?>
<div class="entete"><h1><?= e($titre) ?></h1></div>
<?php if ($erreurs): ?><div class="alerte alerte-error"><ul><?php foreach ($erreurs as $m) echo '<li>'.e($m).'</li>'; ?></ul></div><?php endif; ?>
<?php if (!$filieres || !$niveaux): ?>
  <div class="alerte alerte-error">Il faut d'abord créer au moins une <a href="../filieres/form.php">filière</a> et un <a href="../niveaux/form.php">niveau</a>.</div>
<?php else: ?>
<div class="carte">
<form method="post" class="formulaire">
  <div class="champ"><label for="matricule">Matricule *</label>
    <input type="text" id="matricule" name="matricule" maxlength="20" value="<?= e($data['matricule']) ?>" required></div>
  <div class="champ"><label for="nom">Nom *</label>
    <input type="text" id="nom" name="nom" maxlength="50" value="<?= e($data['nom']) ?>" required></div>
  <div class="champ"><label for="prenom">Prénom *</label>
    <input type="text" id="prenom" name="prenom" maxlength="80" value="<?= e($data['prenom']) ?>" required></div>
  <div class="champ"><label for="date_naissance">Date de naissance *</label>
    <input type="date" id="date_naissance" name="date_naissance" value="<?= e($data['date_naissance']) ?>" required></div>
  <div class="champ"><label for="email">Email *</label>
    <input type="email" id="email" name="email" maxlength="120" value="<?= e($data['email']) ?>" required></div>
  <div class="champ"><label for="filiere_id">Filière *</label>
    <select id="filiere_id" name="filiere_id" required>
      <option value="">-- Choisir --</option>
      <?php foreach ($filieres as $f): ?>
        <option value="<?= $f['id'] ?>" <?= (int)$data['filiere_id'] === (int)$f['id'] ? 'selected' : '' ?>><?= e($f['code'].' – '.$f['nom']) ?></option>
      <?php endforeach; ?>
    </select></div>
  <div class="champ"><label for="niveau_id">Niveau *</label>
    <select id="niveau_id" name="niveau_id" required>
      <option value="">-- Choisir --</option>
      <?php foreach ($niveaux as $n): ?>
        <option value="<?= $n['id'] ?>" <?= (int)$data['niveau_id'] === (int)$n['id'] ? 'selected' : '' ?>><?= e($n['code'].($n['libelle'] ? ' – '.$n['libelle'] : '')) ?></option>
      <?php endforeach; ?>
    </select></div>
  <button class="btn btn-primary"><?= $id ? 'Enregistrer les modifications' : 'Ajouter' ?></button>
  <a class="btn btn-gris" href="liste.php">Annuler</a>
</form>
</div>
<?php endif; ?>
<?php include '../includes/footer.php'; ?>
