<?php
require '../db.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    die("Bạn không có quyền!");
}

$id = $_GET['id'];
$stmt = $mysqli->prepare("DELETE FROM products WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: index.php");
