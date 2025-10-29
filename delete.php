<?php
require 'db.php';
$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("DELETE FROM materiais WHERE id = ?");
$stmt->execute([$id]);

header("Location: index.php");
exit;
?>