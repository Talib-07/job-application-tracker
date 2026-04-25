<?php
include "db.php";

$id = $_GET['id'];

// secure fetch
$stmt = $conn->prepare("SELECT * FROM jobs WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Job</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background: #f5f7fb;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.header {
    background: linear-gradient(135deg,#4f46e5,#7c3aed);
    padding: 15px;
    color: white;
    border-radius: 10px;
    margin-bottom: 20px;
}
/* Card */
.card {
    width: 400px;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

/* Title */
h2 {
    margin-bottom: 15px;
    text-align: center;
}

/* Inputs */
input, select {
    width: 100%;
    padding: 12px;
    margin-bottom: 12px;
    border-radius: 6px;
    border: 1px solid #ddd;
    outline: none;
}

/* Button */
button {
    width: 100%;
    padding: 12px;
    border-radius: 6px;
    border: none;
    background: #4f46e5;
    color: white;
    font-weight: 600;
    cursor: pointer;
}

button:hover {
    background: #4338ca;
}

/* Back link */
.back {
    display: block;
    margin-top: 10px;
    text-align: center;
    text-decoration: none;
    color: #555;
}
</style>

</head>

<body>

<div class="card">

<h2>Edit Job</h2>

<form action="update.php" method="POST">

    <input type="hidden" name="id" value="<?= $data['id'] ?>">

    <input type="text" name="company" value="<?= htmlspecialchars($data['company']) ?>" required>

    <input type="text" name="role" value="<?= htmlspecialchars($data['role']) ?>" required>

    <select name="status">
        <option <?= $data['status']=="Applied"?"selected":"" ?>>Applied</option>
        <option <?= $data['status']=="Interview"?"selected":"" ?>>Interview</option>
        <option <?= $data['status']=="Rejected"?"selected":"" ?>>Rejected</option>
        <option <?= $data['status']=="Offer"?"selected":"" ?>>Offer</option>
    </select>

    <input type="date" name="date" value="<?= $data['applied_date'] ?>" required>

    <button type="submit">Update Job</button>

</form>

<a class="back" href="index.php">← Back to Dashboard</a>

</div>

</body>
</html>