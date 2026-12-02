<?php
require '../config.php';
$root = '../'; $active = 'niveaux';
$id = (int)($_GET['id'] ?? 0);
$data = ['code' => '', 'libelle' => ''];
$erreurs = [];

if ($id) {   // Mode modification : on charge l'enregistrement
    $st = $pdo->prepare("SELECT * FROM niveaux WHERE id = ?");
    $st->execute([$id]);
    $data = $st->fetch();
    if (!$data) { flash('error', 'Niveau introuvable.'); header('Location: liste.php'); exit; }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['code']    = trim($_POST['code'] ?? '');
    $data['libelle'] = trim($_POST['libelle'] ?? '');
    if ($data['code'] === '') $erreurs[] = "Le code est obligatoire (ex : L1).";

    if (!$erreurs) {
        try {
            if ($id) {
                $pdo->prepare("UPDATE niveaux SET code=?, libelle=? WHERE id=?")
                    ->execute([$data['code'], $data['libelle'], $id]);
                flash('success', 'Niveau modifié avec succès.');
            } else {
                $pdo->prepare("INSERT INTO niveaux (code, libelle) VALUES (?, ?)")
                    ->execute([$data['code'], $data['libelle']]);
                flash('success', 'Niveau ajouté avec succès.');
            }
            header('Location: liste.php'); exit;
        } catch (PDOException $e) {
            $erreurs[] = ($e->errorInfo[1] ?? 0) == 1062 ? "Ce code de niveau existe déjà." : "Erreur : " . $e->getMessage();
        }
    }
}
$titre = $id ? 'Modifier un niveau' : 'Ajouter un niveau';
include '../includes/header.php';
?>
<div class="entete"><h1><?= e($titre) ?></h1></div>
<?php if ($erreurs): ?><div class="alerte alerte-error"><ul><?php foreach ($erreurs as $m) echo '<li>'.e($m).'</li>'; ?></ul></div><?php endif; ?>
<div class="carte">
<form method="post" class="formulaire">
  <div class="champ"><label for="code">Code *</label>
    <input type="text" id="code" name="code" maxlength="10" value="<?= e($data['code']) ?>" placeholder="L1" required></div>
  <div class="champ"><label for="libelle">Libellé</label>
    <input type="text" id="libelle" name="libelle" maxlength="100" value="<?= e($data['libelle']) ?>" placeholder="Licence 1"></div>
  <button class="btn btn-primary"><?= $id ? 'Enregistrer les modifications' : 'Ajouter' ?></button>
  <a class="btn btn-gris" href="liste.php">Annuler</a>
</form>
</div>
<?php include '../includes/footer.php'; ?>
