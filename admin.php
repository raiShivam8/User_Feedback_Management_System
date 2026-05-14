<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch data
$submissions = $conn->query("SELECT * FROM submissions")->fetchAll(PDO::FETCH_ASSOC);
$users = $conn->query("SELECT firstname, lastname, gender, email, role FROM users")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/admin.css?v=2">
    <title>Admin Panel</title>
</head>

<body>

    <div class="main">

        <!-- SIDEBAR -->
        <div class="sidebar">
            <h2>Admin Panel</h2>
            <p><?php echo $_SESSION['user']; ?></p>

            <a href="#feedback">📩 Feedback</a>
            <a href="#users">👥 Users</a>
            <a href="logout.php">🚪 Logout</a>
        </div>

        <!-- CONTENT -->
        <div class="content">

            <h1>Welcome Admin 👋</h1>

            <!-- FEEDBACK SECTION -->
            <div class="card" id="feedback">
                <h2>User Feedback</h2>

                <div class="table-container">
                    <table>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Message</th>
                        </tr>

                        <?php foreach ($submissions as $row): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= $row['user_name'] ?></td>
                                <td title="<?= htmlspecialchars($row['message']) ?>">
                                    <?= htmlspecialchars($row['message']) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            </div>

            <!-- USERS SECTION -->
            <div class="card" id="users">
                <h2>All Users</h2>

                <div class="table-container">
                    <table>
                        <tr>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Gender</th>
                            <th>Email</th>
                            <th>Role</th>
                        </tr>

                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td><?= $u['firstname'] ?></td>
                                <td><?= $u['lastname'] ?></td>
                                <td><?= $u['gender'] ?></td>
                                <td><?= $u['email'] ?></td>
                                <td><?= $u['role'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            </div>

        </div>

    </div>

</body>

</html>