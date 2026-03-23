<?php

/*
 * Author@ Navjodh Sing Kundan, T00731715
 * This is frontend that allows user to update event info.
 */

session_start();

include '../sidebar.php';
include '../header.php';
require_once 'eventMagController.php';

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
         <form method="GET" action="updateEvent.php" class="searchFilterForm">
            <input type="text" name="search" placeholder="search" value="<?= $_GET['search'] ?? '' ?>">
            
            <button type="submit"><i class="fa-solid fa-magnifying-glass"></i>Search</button>
        </form>
        <?php if(isset($_GET['success'])): ?>
        <p>Event successfully deleted.</p>
        <?php elseif(isset($_GET['unsuccess'])): ?>
        <p>Error deleting event.</p>
        <?php endif; ?>
        <table>
            <tr>
                <th>Event ID</th>
                <th>Title</th>
                <th>Category</th>
                <th>Event Date</th>
                <th>Event Time</th>
                <th>Location</th>
                <th></th>
                <th></th>
            </tr>

            <?php while($row = $allList->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td><?= htmlspecialchars($row['eventID']); ?></td>
                    <td><?= htmlspecialchars($row['title']); ?></td>
                    <td><?= htmlspecialchars($row['category']); ?></td>
                    <td><?= $row['eventDate']; ?></td>
                    <td><?= $row['eventTime']; ?></td>
                    <td><?= htmlspecialchars($row['location']); ?></td>
                    <td><a href="editEvent.php?eventID=<?= htmlspecialchars($row['eventID']); ?>">Edit</a></td>
                    <td>
                        <form method="post" action="eventMagController.php?action=deleteEvent&id=<?= $row['eventID']; ?>">
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
        <p><a href="eventMagView.php" class="goBack">Back to event management page</a></p>
    </div>
</main>