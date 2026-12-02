<?php
require '../config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    try {
        $pdo->prepare("DELETE FROM filieres WHERE id = ?")->execute([$id]);
        flash('success', 'Filière supprimée.');
    } catch (PDOException $e) {
        flash('error', ($e->errorInfo[1] ?? 0) == 1451
            ? "Suppression impossible : des étudiants sont inscrits dans cette filière."
            : "Erreur : " . $e->getMessage());
    }
}
header('Location: liste.php'); exit;
