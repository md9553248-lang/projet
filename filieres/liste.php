<?php
require '../config.php';
$root = '../'; $titre = 'Filières'; $active = 'filieres';
$rows = $pdo->query("SELECT f.*, COUNT(e.id) AS nb
                     FROM filieres f LEFT JOIN etudiants e ON e.filiere_id = f.id
                     GROUP BY f.id ORDER BY f.nom")->fetchAll();
include '../includes/header.php';
?>
<div class="entete"><h1>Filières</h1><a class="btn btn-primary" href="form.php">+ Ajouter une filière</a></div>
<div class="table-scroll">
<table>
  <tr><th>Code</th><th>Nom</th><th>Description</th><th>Étudiants</th><th>Actions</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr>
    <td><?= e($r['code']) ?></td>
    <td><?= e($r['nom']) ?></td>
    <td><?= e($r['description']) ?></td>
    <td><?= $r['nb'] ?></td>
    <td class="actions">
      <a class="btn btn-edit btn-sm" href="form.php?id=<?= $r['id'] ?>">Modifier</a>
      <form method="post" action="supprimer.php" onsubmit="return confirm('Supprimer cette filière ?');">
        <input type="hidden" name="id" value="<?= $r['id'] ?>">
        <button class="btn btn-danger btn-sm">Supprimer</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="5" class="vide">Aucune filière enregistrée.</td></tr><?php endif; ?>
</table>
</div>
<?php include '../includes/footer.php'; ?>
