<?php

/*
 * Author@ Navjodh Singh Kundan, T00731715
 * This is frontend of user.
 */

session_start();

if (!isset($_SESSION['userID'])){
    header("Location: ../../SignupAndLogin/views/LoginSignup.php");
    exit();
}

include '../sidebar.php';
include '../header.php';
include 'userMagController.php';

$controller = new userMagController();
$users = $controller->getAllUsers($_SESSION['userID']);

?>

<main>
    <link rel="stylesheet" href="../../UIstyling/dashboardCSS.css">
    <div class="mainContent">
        <h2>View all users</h2>
        <form method="GET" action="userMagView.php" class="searchFilterForm">
            <input type="text" name="search" placeholder="search" value="<?= $_GET['search'] ?? '' ?>">
            
            <select name="status">
                <option value="">All users</option>
                <option value="registered" <?= (($_GET['status'] ?? '') === 'registered') ? 'selected' : '' ?>>Registered</option>
                <option value="blocked" <?= (($_GET['status'] ?? '') === 'blocked') ? 'selected' : '' ?>>Blocked</option>
            </select>
            
            <button type="submit"><i class="fa-solid fa-magnifying-glass"></i>Search</button>
        </form>
        <table>
            <tr>
                <th>User Name</th>
                <th>Event Title</th>
                <th>Registration Date</th>
                <th>Status</th>
                <th></th>
            </tr>
            <?php while($row = $users->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><?= htmlspecialchars($row['name']); ?></td>
                <td><?= htmlspecialchars($row['title']); ?></td>
                <td><?= htmlspecialchars($row['regDate']); ?></td>
                <td><?= htmlspecialchars($row['status']); ?></td>
                <td>
                    <form method="post" action="userMagController.php?action=blockUser&id=<?= htmlspecialchars($row['regID']); ?>">
                        <button type="submit">block</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</main>