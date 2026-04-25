<?php
include "db.php";

$c = $_POST['company'];
$r = $_POST['role'];
$s = $_POST['status'];
$d = $_POST['date'];

$conn->query("INSERT INTO jobs (company,role,status,applied_date)
VALUES ('$c','$r','$s','$d')");

header("Location: index.php");
?>