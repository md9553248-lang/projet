<?php
require 'config.php';
$root = ''; $titre = 'Accueil'; $active = 'accueil';
$nbEtu = $pdo->query("SELECT COUNT(*) FROM etudiants")->fetchColumn();
$nbFil = $pdo->query("SELECT COUNT(*) FROM filieres")->fetchColumn();
$nbNiv = $pdo->query("SELECT COUNT(*) FROM niveaux")->fetchColumn();
include 'includes/header.php';
?>
<div class="entete"><h1>Tableau de bord</h1></div>
<div class="grille">
  <a class="carte stat" href="etudiants/liste.php"><strong><?= $nbEtu ?></strong>Étudiants</a>
  <a class="carte stat" href="filieres/liste.php"><strong><?= $nbFil ?></strong>Filières</a>
  <a class="carte stat" href="niveaux/liste.php"><strong><?= $nbNiv ?></strong>Niveaux</a>
</div>
<?php include 'includes/footer.php'; ?>
