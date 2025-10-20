<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    echo "<div class='alert alert-danger text-center mt-4'>🚫 You are not authorized to view this page.</div>";
    exit;
}

include 'db.php';

if(!isset($_GET['id'])) {
    echo "<div class='alert alert-warning'>No product selected to delete.</div>";
    exit;
}

$id = intval($_GET['id']);

$conn->query("DELETE FROM products WHERE id=$id");

header("Location: dashboard.php");
exit;
?>
