<?php
require 'connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM exam_hotels WHERE hotelID = ?');
    $stmt->execute([$id]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Delete hotels</title>
</head>
<body>
    <p>Are you sure you want to delete this ?</p>
    <form method="post">
        <button type="submit">Yes, delete</button>
        <a href="index.php">Cancel</a>
    </form>
</body>
</html>