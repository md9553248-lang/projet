<?php
require_once __DIR__ . '/../config.php';
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$active = $active ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre ?? 'Gestion des étudiants') ?></title>
  <link rel="stylesheet" href="<?= $root ?>css/style.css">
</head>
<body>
<header class="topbar">
  <div class="conteneur">
    <a class="logo" href="<?= $root ?>index.php">🎓 Gestion des étudiants</a>
    <nav>
      <a href="<?= $root ?>index.php" class="<?= $active==='accueil'?'actif':'' ?>">Accueil</a>
      <a href="<?= $root ?>etudiants/liste.php" class="<?= $active==='etudiants'?'actif':'' ?>">Étudiants</a>
      <a href="<?= $root ?>filieres/liste.php" class="<?= $active==='filieres'?'actif':'' ?>">Filières</a>
      <a href="<?= $root ?>niveaux/liste.php" class="<?= $active==='niveaux'?'actif':'' ?>">Niveaux</a>
    </nav>
  </div>
</header>
<main class="conteneur">
<?php if ($flash): ?>
  <div class="alerte alerte-<?= e($flash[0]) ?>"><?= e($flash[1]) ?></div>
<?php endif; ?>
