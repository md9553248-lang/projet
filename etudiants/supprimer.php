<?php
require '../config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    try {
        $pdo->prepare("DELETE FROM etudiants WHERE id = ?")->execute([$id]);
        flash('success', 'Étudiant supprimé.');
    } catch (PDOException $e) {
        flash('error', "Erreur : " . $e->getMessage());
    }
}
header('Location: liste.php'); exit;
