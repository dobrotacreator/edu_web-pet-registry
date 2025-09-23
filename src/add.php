<?php
require_once 'config.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $type = trim($_POST['type'] ?? '');
    $birth_date = trim($_POST['birth_date'] ?? '');

    // Валидация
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
        $stmt = $mysqli->prepare("INSERT INTO tasks (title, description, type, birth_date) VALUES (?, ?, ?, ?)");
        if (!$stmt) {
            die("Ошибка подготовки запроса: " . htmlspecialchars($mysqli->error));
        }
        $stmt->bind_param("ssss", $title, $description, $type, $birth_date);
        if ($stmt->execute()) {
            $stmt->close();
            header("Location: index.php?msg=" . urlencode("Запись успешно добавлена"));
            exit;
        } else {
            $errors[] = "Ошибка при сохранении: " . htmlspecialchars($stmt->error);
            $stmt->close();
        }
    }
}
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <title>Добавить запись — Учёт домашних животных</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <a href="index.php" class="btn btn-link mb-3">&larr; Назад</a>
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">Добавить запись</h4>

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
          <label class="form-label">Название (имя животного)</label>
          <input type="text" name="title" class="form-control" maxlength="255" required value="<?php echo isset($title) ? htmlspecialchars($title) : ''; ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Тип (например, кошка, собака)</label>
          <input type="text" name="type" class="form-control" maxlength="100" value="<?php echo isset($type) ? htmlspecialchars($type) : ''; ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Дата рождения</label>
          <input type="date" name="birth_date" class="form-control" value="<?php echo isset($birth_date) ? htmlspecialchars($birth_date) : ''; ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Описание</label>
          <textarea name="description" class="form-control" rows="4"><?php echo isset($description) ? htmlspecialchars($description) : ''; ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Сохранить</button>
      </form>
    </div>
  </div>
</div>
</body>
</html>
<?php $mysqli->close(); ?>
