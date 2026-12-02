<?php
require '../config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    try {
        $pdo->prepare("DELETE FROM niveaux WHERE id = ?")->execute([$id]);
        flash('success', 'Niveau supprimé.');
    } catch (PDOException $e) {
        flash('error', ($e->errorInfo[1] ?? 0) == 1451
            ? "Suppression impossible : des étudiants appartiennent à ce niveau."
            : "Erreur : " . $e->getMessage());
    }
}
header('Location: liste.php'); exit;
