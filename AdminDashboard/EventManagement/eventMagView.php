<?php

/*
 * Author@ Navjodh Singh Kundan, T00731715
 * This is front end view to user
 */

session_start();

include '../sidebar.php';
include '../header.php';

if (!isset($_SESSION['userID'])){
    header("Location: ../../SignupAndLogin/views/LoginSignup.php");
    exit();
}

?>

<main>
    <link rel="stylesheet" href="../../UIstyling/dashboardCSS.css">
    <div class="mainContent">
        <ul class="eventMagView">
            <li><a href="createNewEvent.php">Create new events</a></li>
            <li><a href="viewAllEvents.php">View all events</a></li>
            <li><a href="updateEvent.php">update an event</a></li>
        </ul>
    </div>
</main>