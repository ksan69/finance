<?php
require_once 'config.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    die("ID не указан");
}

try {
    $stmt = $pdo->prepare("DELETE FROM expenses WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: index.php?msg=deleted");
    exit;
} catch (Exception $e) {
    die("Ошибка удаления: " . $e->getMessage());
}
?>