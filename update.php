<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["matric"])) {
    header("Location: login.php");
    exit;
}

$matric = $_GET["matric"] ?? ($_POST["matric"] ?? "");
if ($matric === "") {
    header("Location: users.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $role = trim($_POST["role"] ?? "");

    if ($name !== "" && $role !== "") {
        $stmt = mysqli_prepare($conn, "UPDATE users SET name = ?, role = ? WHERE matric = ?");
        mysqli_stmt_bind_param($stmt, "sss", $name, $role, $matric);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: users.php");
        exit;
    }
}

$stmt = mysqli_prepare($conn, "SELECT matric, name, role FROM users WHERE matric = ?");
mysqli_stmt_bind_param($stmt, "s", $matric);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user   = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user) {
    header("Location: users.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update User - Lab 5b</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        .row { margin-bottom: 10px; }
        label { display: inline-block; width: 110px; }
    </style>
</head>
<body>
    <h2>Update User</h2>

    <form method="POST" action="">
        <div class="row">
            <label for="matric">Matric</label>
            <input type="text" id="matric" name="matric" value="<?php echo htmlspecialchars($user["matric"]); ?>" readonly>
        </div>
        <div class="row">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user["name"]); ?>" required>
        </div>
        <div class="row">
            <label for="role">Access Level</label>
            <input type="text" id="role" name="role" value="<?php echo htmlspecialchars($user["role"]); ?>" required>
        </div>
        <button type="submit">Update</button>
        <a href="users.php">Cancel</a>
    </form>
</body>
</html>