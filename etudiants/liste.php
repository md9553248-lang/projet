<?php
require '../config.php';
$root = '../'; $titre = 'Étudiants'; $active = 'etudiants';
$q = trim($_GET['q'] ?? '');
$sql = "SELECT e.*, f.nom AS filiere, n.code AS niveau
        FROM etudiants e
        JOIN filieres f ON f.id = e.filiere_id
        JOIN niveaux  n ON n.id = e.niveau_id";
$params = [];
if ($q !== '') {
    $sql .= " WHERE e.matricule LIKE ? OR e.nom LIKE ? OR e.prenom LIKE ? OR e.email LIKE ?";
    $params = array_fill(0, 4, "%$q%");
}
$sql .= " ORDER BY e.nom, e.prenom";
$st = $pdo->prepare($sql);
$st->execute($params);
$rows = $st->fetchAll();
include '../includes/header.php';
?>
<div class="entete"><h1>Liste des étudiants</h1><a class="btn btn-primary" href="form.php">+ Ajouter un étudiant</a></div>
<form class="recherche" method="get">
  <input type="text" name="q" value="<?= e($q) ?>" placeholder="Rechercher (matricule, nom, prénom, email)...">
  <button class="btn btn-primary">Rechercher</button>
  <?php if ($q !== ''): ?><a class="btn btn-gris" href="liste.php">Réinitialiser</a><?php endif; ?>
</form>
<div class="table-scroll">
<table>
  <tr><th>Matricule</th><th>Nom</th><th>Prénom</th><th>Naissance</th><th>Email</th><th>Filière</th><th>Niveau</th><th>Actions</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr>
    <td><?= e($r['matricule']) ?></td>
    <td><?= e($r['nom']) ?></td>
    <td><?= e($r['prenom']) ?></td>
    <td><?= e(date('d/m/Y', strtotime($r['date_naissance']))) ?></td>
    <td><?= e($r['email']) ?></td>
    <td><?= e($r['filiere']) ?></td>
    <td><?= e($r['niveau']) ?></td>
    <td class="actions">
      <a class="btn btn-edit btn-sm" href="form.php?id=<?= $r['id'] ?>">Modifier</a>
      <form method="post" action="supprimer.php" onsubmit="return confirm('Supprimer cet étudiant ?');">
        <input type="hidden" name="id" value="<?= $r['id'] ?>">
        <button class="btn btn-danger btn-sm">Supprimer</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="8" class="vide">Aucun étudiant trouvé.</td></tr><?php endif; ?>
</table>
</div>
<?php include '../includes/footer.php'; ?>
