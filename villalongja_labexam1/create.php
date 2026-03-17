<?php include 'database.php'; ?>

<?php
if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email = $_POST['email'];

    $stmt = $pdo->prepare("INSERT INTO users (username, password, email) VALUES (?, ?, ?)");
    $stmt->execute([$username, $password, $email]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add User</title>
<style>
body { font-family: Arial; background:#eee; }
.container { width:40%; margin:auto; background:#fff; padding:15px; }
input { width:95%; padding:8px; margin:5px 0; }
</style>
</head>

<body>
<div class="container">
<h2>Add User</h2>

<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<input type="email" name="email" placeholder="Email" required>
<button name="submit">Save</button>
</form>

<a href="index.php">Back</a>
</div>
</body>
</html>