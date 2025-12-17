<?php
require_once 'config.php';

$category = $_GET['category'] ?? '';
$date_from = $_GET['date_from'] ?? '';
$date_to = $_GET['date_to'] ?? '';

$sql = "SELECT * FROM expenses WHERE 1=1";
$params = [];

if ($category) {
    $sql .= " AND category = :category";
    $params[':category'] = $category;
}
if ($date_from) {
    $sql .= " AND expense_date >= :date_from";
    $params[':date_from'] = $date_from;
}
if ($date_to) {
    $sql .= " AND expense_date <= :date_to";
    $params[':date_to'] = $date_to;
}
$sql .= " ORDER BY expense_date DESC, id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$expenses = $stmt->fetchAll(PDO::FETCH_ASSOC);

$catStmt = $pdo->query("SELECT DISTINCT category FROM expenses ORDER BY category");
$categories = $catStmt->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Учёт расходов</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <h1>Мои расходы</h1>

    <a href="add.php">➕ Добавить расход</a>

    <div class="filters">
        <h3>Фильтры</h3>
        <form method="GET">
            <label>Категория:
                <select name="category">
                    <option value="">— Все —</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= htmlspecialchars($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>С даты:
                <input type="date" name="date_from" value="<?= htmlspecialchars($date_from) ?>">
            </label>

            <label>По дату:
                <input type="date" name="date_to" value="<?= htmlspecialchars($date_to) ?>">
            </label>

            <button type="submit">Применить</button>
            <a href="index.php">Сбросить</a>
        </form>
    </div>

    <?php if (empty($expenses)): ?>
        <p>Нет записей.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Дата</th>
                    <th>Сумма</th>
                    <th>Категория</th>
                    <th>Описание</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($expenses as $exp): ?>
                    <tr>
                        <td><?= htmlspecialchars($exp['expense_date']) ?></td>
                        <td><?= number_format($exp['amount'], 2, ',', ' ') ?>₽</td>
                        <td><?= htmlspecialchars($exp['category']) ?></td>
                        <td><?= htmlspecialchars($exp['description']) ?></td>
                        <td class="actions">
                            <a href="view.php?id=<?= $exp['id'] ?>">👁️</a>
                            <a href="add.php?id=<?= $exp['id'] ?>">✏️</a>
                            <a href="delete.php?id=<?= $exp['id'] ?>" onclick="return confirm('Удалить?')">🗑️</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>