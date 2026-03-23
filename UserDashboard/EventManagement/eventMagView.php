<?php

/*
 * Author@ Navjodh Singh Kundan, T00731715
 * This file is the front face to user that displays all the necessary info to user.
 */

session_start();

if (!isset($_SESSION['userID'])){
    header("Location: ../../SignupAndLogin/views/LoginSignup.php");
    exit();
}

include '../sidebar.php';
include '../header.php';
require_once 'eventMagController.php';

$controller = new eventMagController();//calling controller 
$events = $controller->getAllEvents();//calling function
?>

<main>
    <link rel="stylesheet" href="../../UIstyling/dashboardCSS.css">
    <div class="eventContainer">
        
        <form method="GET" action="eventMagView.php?action=filterByOrder" class="filterForm">
            <input 
                type="text"
                name="search"
                placeholder="search"
                value="<?= $_GET['search'] ?? '' ?>">
            
            <button type="submit"><i class="fa-solid fa-magnifying-glass"></i>Search</button>
        </form>
        
        <?php while ($row = $events->fetch(PDO::FETCH_ASSOC)): ?>
        <a href="registerEvent.php?id=<?= $row['eventID']; ?>" class="eventCard">
            <?php $eventImage = $controller->getImageName($row['eventID']); ?>
            <img src="../../Images/eventImages/<?= $eventImage['imageName']; ?>" alt='Event Image'>
            <div class="eventInfo">
                <h3><?= htmlspecialchars($row['title']); ?></h3>
                <p><?= htmlspecialchars($row['category']); ?></p>
                <p><?= htmlspecialchars($row['eventDate']); ?></p>
                <p><?= htmlspecialchars($row['eventTime']); ?></p>
            </div>
        </a>
        <?php endwhile; ?>
    </div>
</main>