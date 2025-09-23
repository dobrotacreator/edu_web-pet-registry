<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$status = isset($_POST['status']) ? trim($_POST['status']) : '';


$allowed_statuses = ['available','transferred','lost','died'];

if ($id <= 0 || !in_array($status, $allowed_statuses, true)) {
    header("Location: index.php?msg=" . urlencode("Неверные данные для обновления статуса"));
    exit;
}

$stmt = $mysqli->prepare("UPDATE tasks SET status = ? WHERE id = ?");
if (!$stmt) {
    die("Ошибка подготовки запроса: " . htmlspecialchars($mysqli->error));
}
$stmt->bind_param("si", $status, $id);
if ($stmt->execute()) {
    $stmt->close();
    header("Location: index.php?msg=" . urlencode("Статус обновлён"));
    exit;
} else {
    $err = htmlspecialchars($stmt->error);
    $stmt->close();
    header("Location: index.php?msg=" . urlencode("Ошибка при обновлении статуса: $err"));
    exit;
}
