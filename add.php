<?php
require_once 'config.php';

$id = $_GET['id'] ?? null;
$expense = null;

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM expenses WHERE id = ?");
    $stmt->execute([$id]);
    $expense = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$expense) {
        die("Запись не найдена.");
    }
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = trim($_POST['amount']);
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);
    $expense_date = $_POST['expense_date'];

    if (!$amount || !is_numeric($amount) || $amount <= 0) {
        $message = "Сумма должна быть положительным числом.";
    } elseif (!$category) {
        $message = "Категория обязательна.";
    } elseif (!$expense_date) {
        $message = "Дата обязательна.";
    } else {
        try {
            if ($id) {
                $stmt = $pdo->prepare("
                    UPDATE expenses 
                    SET amount = ?, category = ?, description = ?, expense_date = ? 
                    WHERE id = ?
                ");
                $stmt->execute([$amount, $category, $description, $expense_date, $id]);
                $message = "Запись обновлена.";
            } else {
                $stmt = $pdo->prepare("
                    INSERT INTO expenses (amount, category, description, expense_date) 
                    VALUES (?, ?, ?, ?)
                ");
                $stmt->execute([$amount, $category, $description, $expense_date]);
                $message = "Расход добавлен.";
            }
            header("Location: index.php");
            exit;
        } catch (Exception $e) {
            $message = "Ошибка: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= $id ? 'Редактировать' : 'Добавить' ?> расход</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: inline-block; width: 120px; }
        input, textarea, select { width: 300px; padding: 5px; }
        .error { color: red; }
    </style>
</head>
<body>
    <h1><?= $id ? 'Редактировать' : 'Добавить' ?> расход</h1>

    <?php if ($message): ?>
        <p class="<?= strpos($message, 'Ошибка') !== false ? 'error' : 'success' ?>">
            <?= htmlspecialchars($message) ?>
        </p>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Сумма:</label>
            <input type="number" name="amount" step="0.01" min="0.01" required
                   value="<?= htmlspecialchars($expense['amount'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Категория:</label>
            <input type="text" name="category" required
                   value="<?= htmlspecialchars($expense['category'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Дата:</label>
            <input type="date" name="expense_date" required
                   value="<?= htmlspecialchars($expense['expense_date'] ?? date('Y-m-d')) ?>">
        </div>

        <div class="form-group">
            <label>Описание:</label>
            <textarea name="description" rows="3"><?= htmlspecialchars($expense['description'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label></label>
            <button type="submit"><?= $id ? 'Сохранить' : 'Добавить' ?></button>
            <a href="index.php">Отмена</a>
        </div>
    </form>
</body>
</html>