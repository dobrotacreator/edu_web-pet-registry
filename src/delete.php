<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($id <= 0) {
    header("Location: index.php?msg=" . urlencode("Неверный id"));
    exit;
}

$stmt = $mysqli->prepare("DELETE FROM tasks WHERE id = ?");
if (!$stmt) {
    die("Ошибка подготовки запроса: " . htmlspecialchars($mysqli->error));
}
$stmt->bind_param("i", $id);
if ($stmt->execute()) {
    $stmt->close();
    header("Location: index.php?msg=" . urlencode("Запись удалена"));
    exit;
} else {
    $err = htmlspecialchars($stmt->error);
    $stmt->close();
    header("Location: index.php?msg=" . urlencode("Ошибка при удалении: $err"));
    exit;
}
