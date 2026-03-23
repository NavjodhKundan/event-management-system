<?php

/*
 * Author@ Navjodh Singh Kundan, T00731715
 * This file displays all the registeration that user has made.
 */

session_start();

if (!isset($_SESSION['userID'])){
    header("Location: ../../SignupAndLogin/views/LoginSignup.php");
    exit();
}

include '../sidebar.php';
include '../header.php';
require_once 'dashController.php';

$controller = new dashController();
$registrations = $controller->getRegistrationList($_SESSION['userID']);
?>

<main>
    <link rel="stylesheet" href="../../UIstyling/dashboardCSS.css">
    <div class="mainContent">
        <h2>Your Registration</h2>
        <table>
            <tr>
                <th>Title</th>
                <th>Registration Date</th>
                <th>Status</th>
            </tr>
            <?php while($row = $registrations->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><a href="updateRegistration.php?eventID=<?= $row['eventID']; ?>&status=<?= $row['status']; ?>">
                <?= htmlspecialchars($row['title']); ?>
                    </a></td>
                <td><?= $row['regDate']; ?></td>
                <td><?= $row['status']; ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</main>