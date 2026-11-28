<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["matric"])) {
    header("Location: login.php");
    exit;
}

$sql = "SELECT matric, name, role FROM users";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Users List - Lab 5b</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        .top-bar { margin-bottom: 14px; }
        table.fig4-table {
            font-family: "Times New Roman", Times, serif;
            font-size: 20px;
            border-collapse: separate;
            border-spacing: 3px;
            margin-top: 12px;
        }
        table.fig4-table th {
            text-align: center;
            font-weight: bold;
            padding: 4px 12px;
        }
        table.fig4-table td {
            text-align: left;
            padding: 4px 12px;
        }
    </style>
</head>
<body>
    <div class="top-bar">
        Logged in as: <strong><?php echo htmlspecialchars($_SESSION["name"]); ?></strong>
        (<?php echo htmlspecialchars($_SESSION["matric"]); ?>) |
        <a href="register.php">Add User</a> |
        <a href="logout.php">Logout</a>
    </div>

    <table class="fig4-table" border="1">
        <thead>
            <tr>
                <th>Matric</th>
                <th>Name</th>
                <th>Level</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row["matric"]); ?></td>
                    <td><?php echo htmlspecialchars($row["name"]); ?></td>
                    <td><?php echo htmlspecialchars($row["role"]); ?></td>
                    <td>
                        <a href="update.php?matric=<?php echo urlencode($row["matric"]); ?>">Update</a> |
                        <a href="delete.php?matric=<?php echo urlencode($row["matric"]); ?>"
                           onclick="return confirm('Delete this user?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>