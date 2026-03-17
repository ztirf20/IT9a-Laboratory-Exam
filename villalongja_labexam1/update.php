<?php include 'database.php'; ?>

<?php
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['update'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email = $_POST['email'];

    $stmt = $pdo->prepare("UPDATE users SET username=?, password=?, email=? WHERE id=?");
    $stmt->execute([$username, $password, $email, $id]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Update</title>
<style>
body { font-family: Arial; background:#eee; }
.container { width:40%; margin:auto; background:#fff; padding:15px; }
input { width:100%; padding:8px; margin:5px 0; }
</style>
</head>

<body>
<div class="container">
<h2>Update User</h2>

<form method="POST">
<input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
<input type="password" name="password" placeholder="New Password" required>
<input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
<button name="update">Update</button>
</form>

<a href="index.php">Back</a>
</div>
</body>
</html>