<?php

/*
 * Author@ Navjodh Singh Kundan, T00731715
 * This frontend view allows user to view all events listed in database.
 */

session_start();

include '../sidebar.php';
include '../header.php';
include 'eventMagController.php';

if (!isset($_SESSION['userID'])){
    header("Location: ../../SignupAndLogin/views/LoginSignup.php");
    exit();
}

$controller = new eventMagController();
$allList = $controller->getAllEvents();
?>

<main>
    <link rel="stylesheet" href="../../UIstyling/dashboardCSS.css">
    <div class="mainContent">
        <h2>All Events</h2>
        <form method="GET" action="viewAllEvents.php" class="searchFilterForm">
            <input type="text" name="search" placeholder="search" value="<?= $_GET['search'] ?? '' ?>">
            
            <button type="submit"><i class="fa-solid fa-magnifying-glass"></i>Search</button>
        </form>
        <table>
            <tr>
                <th>Event ID</th>
                <th>Title</th>
                <th>Category</th>
                <th>Description</th>
                <th>Event Date</th>
                <th>Event Time</th>
                <th>Location</th>
                <th>Created By</th>
                <th>Created At</th>
            </tr>

            <?php while($row = $allList->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td><?= $row['eventID']; ?></td>
                    <td><?= htmlspecialchars($row['title']); ?></td>
                    <td><?= htmlspecialchars($row['category']); ?></td>
                    <td><?= htmlspecialchars($row['description']); ?></td>
                    <td><?= $row['eventDate']; ?></td>
                    <td><?= $row['eventTime']; ?></td>
                    <td><?= htmlspecialchars($row['location']); ?></td>
                    <td><?= htmlspecialchars($row['createdBy']); ?></td>
                    <td><?= $row['createdAt']; ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
        <p><a href="eventMagView.php" class="goBack">Back to event management page</a></p>
    </div>
</main>