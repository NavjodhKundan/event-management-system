<?php

/*
 * Author@ Navjodh Singh Kundan, T00731715
 * This file allows user to update their registeration for selected event.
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
$getEvent = $controller->getEventInfo($_GET['eventID']);
$event = $getEvent->fetch(PDO::FETCH_ASSOC);

?>

<main>
    <link rel="stylesheet" href="../../UIstyling/dashboardCSS.css">
    <div class="eventDetail">
        <div class="left">
            <?php $eventImage = $controller->getImageName($_GET['eventID']); ?>
            <img src="../../Images/eventImages/<?= $eventImage['imageName'] ?>" alt='Event Image'>
        </div>
        <div class="right">
            <h2><?= htmlspecialchars($event['title']); ?></h2>
            <p><strong>Category:</strong> <?= htmlspecialchars($event['category']); ?></p>
            <p><strong>Date:</strong> <?= htmlspecialchars($event['eventDate']); ?></p>
            <p><strong>Time:</strong> <?= htmlspecialchars($event['eventTime']); ?></p>
            <p><strong>Location:</strong> <?= htmlspecialchars($event['location']); ?></p>
            <p><strong>Description:</strong> <?= htmlspecialchars($event['description']); ?></p>
            <?php if(isset($_GET['status']) !== "blocked"): ?>
            <form method="POST" action="dashController.php?action=eventCancelation">
                <input type="hidden" name="eventID" value="<?= $event['eventID'] ?>">
                <input type="hidden" name="userID" value="<?= $_SESSION['userID'] ?>">
                <button type="submit">Cancel Registration</button>
            </form>
            <?php else: ?>
            
            <?php endif; ?>
        </div>
    </div>
</main>