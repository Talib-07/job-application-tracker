<?php
include "db.php";

$id = $_POST['id'];
$c = $_POST['company'];
$r = $_POST['role'];
$s = $_POST['status'];
$d = $_POST['date'];

// Prepared statement
$stmt = $conn->prepare("UPDATE jobs SET company=?, role=?, status=?, applied_date=? WHERE id=?");
$stmt->bind_param("ssssi", $c, $r, $s, $d, $id);

$stmt->execute();

header("Location: index.php");
?>