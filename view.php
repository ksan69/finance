<?php
require_once 'config.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    die("ID не указан");
}

$stmt = $pdo->prepare("SELECT * FROM expenses WHERE id = ?");
$stmt->execute([$id]);
$expense = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$expense) {
    die("Запись не найдена.");
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Просмотр расхода</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        .field { margin-bottom: 10px; }
        .label { font-weight: bold; }
    </style>
</head>
<body>
    <h1>Расход от <?= htmlspecialchars($expense['expense_date']) ?></h1>

    <div class="field">
        <span class="label">Сумма:</span>
        <span><?= number_format($expense['amount'], 2, ',', ' ') ?>₽</span>
    </div>

    <div class="field">
        <span class="label">Категория:</span>
        <span><?= htmlspecialchars($expense['category']) ?></span>
    </div>

    <div class="field">
        <span class="label">Дата:</span>
        <span><?= htmlspecialchars($expense['expense_date']) ?></span>
    </div>

    <div class="field">
        <span class="label">Описание:</span>
        <span><?= nl2br(htmlspecialchars($expense['description'])) ?></span>
    </div>

    <div class="field">
        <a href="index.php">← Назад к списку</a>
        <a href="add.php?id=<?= $expense['id'] ?>">✏️ Редактировать</a>
    </div>
</body>
</html>