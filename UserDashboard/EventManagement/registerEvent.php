<?php

/*
 * Author@ Navjodh Singh Kundan, T00731715
 * This file gets info from user and register event into database.
 */

session_start();

if (!isset($_SESSION['userID'])){
    header("Location: ../../SignupAndLogin/views/LoginSignup.php");
    exit();
}

include '../sidebar.php';
include '../header.php';
require_once 'eventMagController.php';

$controller = new eventMagController();
$getEvent = $controller->getEventInfo($_GET['id']);
$event = $getEvent->fetch(PDO::FETCH_ASSOC);

?>

<main>
    <link rel="stylesheet" href="../../UIstyling/dashboardCSS.css">
    <div class="eventDetail">
        <div class="left">
            <?php $eventImage = $controller->getImageName($_GET['id']); ?>
            <img src="../../Images/eventImages/<?= $eventImage['imageName'] ?>" alt='Event Image'>
        </div>
        <div class="right">
            <h2><?= htmlspecialchars($event['title']); ?></h2>
            <p><strong>Category:</strong> <?= htmlspecialchars($event['category']); ?></p>
            <p><strong>Date:</strong> <?= htmlspecialchars($event['eventDate']); ?></p>
            <p><strong>Time:</strong> <?= htmlspecialchars($event['eventTime']); ?></p>
            <p><strong>Location:</strong> <?= htmlspecialchars($event['location']); ?></p>
            <p><strong>Description:</strong> <?= htmlspecialchars($event['description']); ?></p>
            
            <form method="POST" action="eventMagController.php?action=registerForEvent&&eventID=<?= $event['eventID'] ?>&&userID=<?= $_SESSION['userID'] ?>">
                <input type="hidden" name="eventID" value="<?= $event['eventID'] ?>">
                <button type="submit">Register</button>
            </form>
            <?php if(isset($_GET['success'])): ?>
            <p>Registration successful!</p>
            <?php elseif(isset($_GET['error'])): ?>
            <p>Registration failed!</p>
            <?php endif; ?>
        </div>
    </div>
</main>