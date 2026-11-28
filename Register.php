<?php
require_once "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matric   = trim($_POST["matric"] ?? "");
    $name     = trim($_POST["name"] ?? "");
    $password = $_POST["password"] ?? "";
    $role     = trim($_POST["role"] ?? "");

    if ($matric === "" || $name === "" || $password === "" || $role === "") {
        $message = "Please fill in all fields and select a role.";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare($conn, "INSERT INTO users (matric, name, password, role) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $matric, $name, $hashedPassword, $role);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Registration successful! <a href='login.php'>Login here</a>.";
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Lab 5b</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        .row { margin-bottom: 10px; }
        label { display: inline-block; width: 90px; }
        .msg { margin-top: 12px; color: #1a5; font-weight: bold; }
    </style>
</head>
<body>
    <h2>User Registration</h2>

    <form method="POST" action="">
        <div class="row">
            <label for="matric">Matric:</label>
            <input type="text" id="matric" name="matric" maxlength="10" required>
        </div>
        <div class="row">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" maxlength="100" required>
        </div>
        <div class="row">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="row">
            <label for="role">Role:</label>
            <select id="role" name="role" required>
                <option value="">Please select</option>
                <option value="lecturer">lecturer</option>
                <option value="student">student</option>
            </select>
        </div>
        <button type="submit">Submit</button>
    </form>

    <?php if ($message !== ""): ?>
        <div class="msg"><?php echo $message; ?></div>
    <?php endif; ?>

    <p><a href="login.php">Back to Login</a></p>
</body>
</html>