<?php
session_start();
require_once "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matric   = trim($_POST["matric"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = mysqli_prepare($conn, "SELECT matric, name, password, role FROM users WHERE matric = ?");
    mysqli_stmt_bind_param($stmt, "s", $matric);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user   = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["matric"] = $user["matric"];
        $_SESSION["name"]   = $user["name"];
        $_SESSION["role"]   = $user["role"];

        header("Location: users.php");
        exit;
    } else {
        $error = 'Invalid username or password, try <a href="login.php">login</a> again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Lab 5b</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 20px;
            margin: 30px;
        }
        .box {
            border: 1px solid #000;
            padding: 12px 16px;
            width: 420px;
            margin-bottom: 20px;
        }
        .row {
            margin-bottom: 8px;
        }
        input[type="text"],
        input[type="password"] {
            font-size: 18px;
            padding: 3px 6px;
        }
        button {
            font-family: Arial, sans-serif;
            font-size: 16px;
            padding: 4px 12px;
            margin-top: 4px;
            margin-bottom: 18px;
        }
        .register-link {
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <?php if ($error === ""): ?>
        <div class="box">
            <form method="POST" action="">
                <div class="row">
                    <label for="matric">Matric:</label>
                    <input type="text" id="matric" name="matric" maxlength="10" size="22" required>
                </div>
                <div class="row">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" size="25" required>
                </div>
                <button type="submit">Login</button>
            </form>

            <div class="register-link">
                <a href="register.php">Register</a> here if you have not.
            </div>
        </div>
    <?php else: ?>
        <div class="box">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>
</body>
</html>