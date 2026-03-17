<?php include 'database.php'; ?>

<?php
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
    $stmt->execute([$id]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Users</title>
<style>
body { font-family: Arial; background:#eee; }
.container { width:70%; margin:auto; background:#fff; padding:15px; }
table { width:100%; border-collapse: collapse; }
th, td { border:1px solid #bbbbbb; padding:8px; text-align:center; }
th { background:#ddd; }
</style>
</head>

<body>
<div class="container">
<h2>Users List</h2>

<a href="create.php">Add User</a>

<table>
<tr>
<th>ID</th>
<th>Username</th>
<th>Password</th>
<th>Email</th>
<th>Action</th>
</tr>

<?php
$stmt = $pdo->query("SELECT * FROM users");

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['username']}</td>
        <td>{$row['password']}</td>
        <td>{$row['email']}</td>
        <td>
            <a href='update.php?id={$row['id']}'>Edit</a> |
            <a href='index.php?delete={$row['id']}'>Delete</a>
        </td>
    </tr>";
}
?>

</table>
</div>
</body>
</html>