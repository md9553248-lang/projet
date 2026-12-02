<?php
require '../config.php';
$root = '../'; $active = 'filieres';
$id = (int)($_GET['id'] ?? 0);
$data = ['code' => '', 'nom' => '', 'description' => ''];
$erreurs = [];

if ($id) {
    $st = $pdo->prepare("SELECT * FROM filieres WHERE id = ?");
    $st->execute([$id]);
    $data = $st->fetch();
    if (!$data) { flash('error', 'Filière introuvable.'); header('Location: liste.php'); exit; }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['code']        = trim($_POST['code'] ?? '');
    $data['nom']         = trim($_POST['nom'] ?? '');
    $data['description'] = trim($_POST['description'] ?? '');
    if ($data['code'] === '') $erreurs[] = "Le code est obligatoire.";
    if ($data['nom'] === '')  $erreurs[] = "Le nom est obligatoire.";

    if (!$erreurs) {
        try {
            if ($id) {
                $pdo->prepare("UPDATE filieres SET code=?, nom=?, description=? WHERE id=?")
                    ->execute([$data['code'], $data['nom'], $data['description'], $id]);
                flash('success', 'Filière modifiée avec succès.');
            } else {
                $pdo->prepare("INSERT INTO filieres (code, nom, description) VALUES (?, ?, ?)")
                    ->execute([$data['code'], $data['nom'], $data['description']]);
                flash('success', 'Filière ajoutée avec succès.');
            }
            header('Location: liste.php'); exit;
        } catch (PDOException $e) {
            $erreurs[] = ($e->errorInfo[1] ?? 0) == 1062 ? "Ce code de filière existe déjà." : "Erreur : " . $e->getMessage();
        }
    }
}
$titre = $id ? 'Modifier une filière' : 'Ajouter une filière';
include '../includes/header.php';
?>
<div class="entete"><h1><?= e($titre) ?></h1></div>
<?php if ($erreurs): ?><div class="alerte alerte-error"><ul><?php foreach ($erreurs as $m) echo '<li>'.e($m).'</li>'; ?></ul></div><?php endif; ?>
<div class="carte">
<form method="post" class="formulaire">
  <div class="champ"><label for="code">Code *</label>
    <input type="text" id="code" name="code" maxlength="20" value="<?= e($data['code']) ?>" placeholder="D2A" required></div>
  <div class="champ"><label for="nom">Nom *</label>
    <input type="text" id="nom" name="nom" maxlength="100" value="<?= e($data['nom']) ?>" required></div>
  <div class="champ"><label for="description">Description</label>
    <textarea id="description" name="description" rows="4"><?= e($data['description']) ?></textarea></div>
  <button class="btn btn-primary"><?= $id ? 'Enregistrer les modifications' : 'Ajouter' ?></button>
  <a class="btn btn-gris" href="liste.php">Annuler</a>
</form>
</div>
<?php include '../includes/footer.php'; ?>
