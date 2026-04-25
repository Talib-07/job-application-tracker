<?php
include "db.php";

// GET values
$search = $_GET['search'] ?? '';
$filter = $_GET['filter'] ?? '';

// Query
$sql = "SELECT * FROM jobs WHERE 1=1";
$params = [];
$types = "";

// Search
if (!empty($search)) {
    $sql .= " AND company LIKE ?";
    $params[] = "%$search%";
    $types .= "s";
}

// Filter
if (!empty($filter)) {
    $sql .= " AND status = ?";
    $params[] = $filter;
    $types .= "s";
}

$sql .= " ORDER BY id DESC";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$data = $stmt->get_result();

// Stats
$total = $conn->query("SELECT COUNT(*) as t FROM jobs")->fetch_assoc()['t'];
$interview = $conn->query("SELECT COUNT(*) as t FROM jobs WHERE status='Interview'")->fetch_assoc()['t'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Job Tracker</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
body { background:#f5f7fb; font-family:Poppins; }

.container { width:1000px; margin:40px auto; }

.header {
    background: linear-gradient(135deg,#4f46e5,#7c3aed);
    padding:20px;
    border-radius:12px;
    color:#fff;
    margin-bottom:20px;
}

.stats { display:flex; gap:15px; margin-bottom:20px; }

.stat-box {
    flex:1;
    padding:20px;
    background:#fff;
    border-radius:12px;
    text-align:center;
    font-weight:600;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

.card {
    background:#fff;
    padding:20px;
    border-radius:12px;
    margin-bottom:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

input, select {
    padding:10px;
    border:1px solid #ddd;
    border-radius:6px;
}

button {
    padding:10px 15px;
    background:#4f46e5;
    color:#fff;
    border:none;
    border-radius:6px;
    cursor:pointer;
}

table { width:100%; border-collapse:collapse; }

th, td { padding:12px; }

th { background:#f1f5f9; }

tr:hover { background:#eef2ff; }

.status {
    padding:5px 10px;
    border-radius:20px;
    color:#fff;
    font-size:12px;
}

.applied { background:#3b82f6; }
.interview { background:#f59e0b; }
.rejected { background:#ef4444; }
.offer { background:#10b981; }

.action a {
    padding:5px 10px;
    border-radius:5px;
    color:#fff;
    text-decoration:none;
}

.edit { background:#10b981; }
.delete { background:#ef4444; }
</style>

</head>

<body>

<div class="container">

<div class="header">
    <h2>💼 Job Application Tracker</h2>
    <p>Manage your applications professionally</p>
</div>

<div class="stats">
    <div class="stat-box">Total Jobs: <?= $total ?></div>
    <div class="stat-box">Interviews: <?= $interview ?></div>
</div>

<div class="card">
<form action="add.php" method="POST" style="display:flex; gap:10px; flex-wrap:wrap;">
    <input type="text" name="company" placeholder="Company" required>
    <input type="text" name="role" placeholder="Role" required>

    <select name="status">
        <option>Applied</option>
        <option>Interview</option>
        <option>Rejected</option>
        <option>Offer</option>
    </select>

    <input type="date" name="applied_date" value="<?= date('Y-m-d') ?>" required>

    <button>Add Job</button>
</form>
</div>

<div class="card">
<form method="GET" style="display:flex; gap:10px;">
    <input type="text" name="search" placeholder="Search company..."
           value="<?= htmlspecialchars($search) ?>">

    <select name="filter">
        <option value="">All</option>
        <option value="Applied" <?= $filter=="Applied"?"selected":"" ?>>Applied</option>
        <option value="Interview" <?= $filter=="Interview"?"selected":"" ?>>Interview</option>
        <option value="Rejected" <?= $filter=="Rejected"?"selected":"" ?>>Rejected</option>
        <option value="Offer" <?= $filter=="Offer"?"selected":"" ?>>Offer</option>
    </select>

    <button>Search</button>
    <button type="button" onclick="window.location.href='index.php'">Reset</button>
</form>
</div>

<div class="card">
<table>

<tr>
<th>ID</th>
<th>Company</th>
<th>Role</th>
<th>Status</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php if($data->num_rows > 0){ ?>
<?php while($row = $data->fetch_assoc()){ ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['company']) ?></td>
<td><?= htmlspecialchars($row['role']) ?></td>

<td>
<span class="status <?= strtolower($row['status']) ?>">
<?= $row['status'] ?>
</span>
</td>

<td><?= $row['applied_date'] ?></td>

<td class="action">
<a class="edit" href="edit.php?id=<?= $row['id'] ?>">Edit</a>
<a class="delete" href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
</td>
</tr>
<?php } ?>
<?php } else { ?>
<tr>
<td colspan="6" style="text-align:center;">No data found</td>
</tr>
<?php } ?>

</table>
</div>

</div>

</body>
</html>