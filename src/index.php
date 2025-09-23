<?php
require_once 'config.php';

$alert = null;
if (isset($_GET['msg'])) {
    $alert = htmlspecialchars($_GET['msg']);
}

$query = "SELECT * FROM tasks ORDER BY created_at DESC";
$result = $mysqli->query($query);

$status_labels = [
    'available'   => 'в наличии',
    'transferred' => 'передан',
    'lost'        => 'потерян',
    'died'        => 'умер',
];

$allowed_statuses = array_keys($status_labels);

$badge_classes = [
    'available'   => 'bg-success',
    'transferred' => 'bg-primary',
    'lost'        => 'bg-danger',
    'died'        => 'bg-dark',
];
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <title>Учёт домашних животных — Список</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Учёт домашних животных</h2>
    <a href="add.php" class="btn btn-success">Добавить запись</a>
  </div>

  <?php if ($alert): ?>
    <div class="alert alert-info"><?php echo $alert; ?></div>
  <?php endif; ?>

  <div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th>Название</th>
          <th>Тип</th>
          <th>Дата рождения</th>
          <th>Описание</th>
          <th>Статус</th>
          <th>Создано</th>
          <th>Действия</th>
        </tr>
      </thead>
      <tbody>
      <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo (int)$row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['title']); ?></td>
            <td><?php echo htmlspecialchars($row['type']); ?></td>
            <td><?php echo $row['birth_date'] ? htmlspecialchars($row['birth_date']) : '-'; ?></td>
            <td><?php echo nl2br(htmlspecialchars($row['description'])); ?></td>
            <td>
              <?php
                $st = $row['status'];
                $label = $status_labels[$st] ?? htmlspecialchars($st);
                $class = $badge_classes[$st] ?? 'bg-secondary';
                echo '<span class="badge ' . htmlspecialchars($class) . '">' . htmlspecialchars($label) . '</span>';
              ?>
            </td>
            <td><?php echo htmlspecialchars($row['created_at']); ?></td>
            <td style="min-width:260px;">
              <a href="edit.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-sm btn-primary">Редактировать</a>

              <!-- Форма смены статуса: select (показываем русские метки, value=англ.) -->
              <form action="update_status.php" method="post" style="display:inline-block; margin-left:6px;">
                <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                <select name="status" class="form-select form-select-sm" style="width:160px; display:inline-block; vertical-align:middle;">
                  <?php foreach ($status_labels as $eng => $rus): ?>
                    <option value="<?php echo htmlspecialchars($eng); ?>" <?php echo ($row['status'] === $eng) ? 'selected' : ''; ?>>
                      <?php echo htmlspecialchars($rus); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <button class="btn btn-sm btn-outline-secondary" type="submit" style="margin-left:6px;">Обновить</button>
              </form>

              <!-- Форма удаления -->
              <form action="delete.php" method="post" style="display:inline-block; margin-left:6px;" onsubmit="return confirm('Удалить запись?');">
                <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                <button class="btn btn-sm btn-danger" type="submit">Удалить</button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="8" class="text-center">Нет записей.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
<?php
$mysqli->close();
?>
