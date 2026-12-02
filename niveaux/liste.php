<?php
require '../config.php';
$root = '../'; $titre = 'Niveaux'; $active = 'niveaux';
$rows = $pdo->query("SELECT n.*, COUNT(e.id) AS nb
                     FROM niveaux n LEFT JOIN etudiants e ON e.niveau_id = n.id
                     GROUP BY n.id ORDER BY n.code")->fetchAll();
include '../includes/header.php';
?>
<div class="entete"><h1>Niveaux d'études</h1><a class="btn btn-primary" href="form.php">+ Ajouter un niveau</a></div>
<div class="table-scroll">
<table>
  <tr><th>Code</th><th>Libellé</th><th>Étudiants</th><th>Actions</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr>
    <td><?= e($r['code']) ?></td>
    <td><?= e($r['libelle']) ?></td>
    <td><?= $r['nb'] ?></td>
    <td class="actions">
      <a class="btn btn-edit btn-sm" href="form.php?id=<?= $r['id'] ?>">Modifier</a>
      <form method="post" action="supprimer.php" onsubmit="return confirm('Supprimer ce niveau ?');">
        <input type="hidden" name="id" value="<?= $r['id'] ?>">
        <button class="btn btn-danger btn-sm">Supprimer</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="4" class="vide">Aucun niveau enregistré.</td></tr><?php endif; ?>
</table>
</div>
<?php include '../includes/footer.php'; ?>
