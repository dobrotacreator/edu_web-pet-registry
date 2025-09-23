<?php
require_once 'config.php';

$errors = [];

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    die("Неверный идентификатор.");
}

// Если POST — обновляем
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $type = trim($_POST['type'] ?? '');
    $birth_date = trim($_POST['birth_date'] ?? '');

    if ($title === '') {
        $errors[] = "Название обязательно.";
    } elseif (mb_strlen($title) > 255) {
        $errors[] = "Название не должно превышать 255 символов.";
    }

    if ($type !== '' && mb_strlen($type) > 100) {
        $errors[] = "Тип не должен превышать 100 символов.";
    }

    if ($birth_date !== '') {
        $d = DateTime::createFromFormat('Y-m-d', $birth_date);
        if (!$d || $d->format('Y-m-d') !== $birth_date) {
            $errors[] = "Неверный формат даты рождения (ожидается YYYY-MM-DD).";
        }
    } else {
        $birth_date = null;
    }

    if (empty($errors)) {
        $stmt = $mysqli->prepare("UPDATE tasks SET title = ?, description = ?, type = ?, birth_date = ? WHERE id = ?");
        if (!$stmt) {
            die("Ошибка подготовки запроса: " . htmlspecialchars($mysqli->error));
        }
        $stmt->bind_param("ssssi", $title, $description, $type, $birth_date, $id);
        if ($stmt->execute()) {
            $stmt->close();
            header("Location: index.php?msg=" . urlencode("Запись обновлена"));
            exit;
        } else {
            $errors[] = "Ошибка при обновлении: " . htmlspecialchars($stmt->error);
            $stmt->close();
        }
    }
} else {
    // GET - загружаем данные
    $stmt = $mysqli->prepare("SELECT * FROM tasks WHERE id = ? LIMIT 1");
    if (!$stmt) {
        die("Ошибка подготовки запроса: " . htmlspecialchars($mysqli->error));
    }
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    if (!$row) {
        die("Запись не найдена.");
    }
    $title = $row['title'];
    $description = $row['description'];
    $type = $row['type'];
    $birth_date = $row['birth_date'];
    $stmt->close();
}
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <title>Редактировать запись — Учёт домашних животных</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <a href="index.php" class="btn btn-link mb-3">&larr; Назад</a>
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">Редактировать запись #<?php echo $id; ?></h4>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <ul class="mb-0">
            <?php foreach ($errors as $e): ?>
              <li><?php echo htmlspecialchars($e); ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form method="post" novalidate>
        <div class="mb-3">
          <label class="form-label">Название</label>
          <input type="text" name="title" class="form-control" maxlength="255" required value="<?php echo htmlspecialchars($title); ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Тип</label>
          <input type="text" name="type" class="form-control" maxlength="100" value="<?php echo htmlspecialchars($type); ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Дата рождения</label>
          <input type="date" name="birth_date" class="form-control" value="<?php echo htmlspecialchars($birth_date); ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Описание</label>
          <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($description); ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Сохранить изменения</button>
      </form>
    </div>
  </div>
</div>
</body>
</html>
<?php $mysqli->close(); ?>
