<?php

/*
 * Author@ Navjodh Singh Kundan, T00731715
 * This is front end that allows user to creat net event and add to database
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
        <h2>Create New Event</h2>
        <form method="post" class="createEvent" action="eventMagController.php?action=addEvent">
            <input type="text" name="title" placeholder="Event Title" required><br>
            
            <input type="text" name="category" placeholder="Event Category" required><br>
            
            <input type="description" name="description" placeholder="Event Description" required><br>
            
            <input type="date" name="date" required><br>
            
            <input type="time" name="time" required><br>
            
            <input type="text" name="location" placeholder="Location" required><br>
            
            <button type="submit">Create Event</button>
            
            <?php if(isset($_GET['success'])): ?>
                <p>Event added.</p>
            <?php elseif(isset($_GET['unsuccess'])):?>
                <p>Error adding event.</p>
            <?php endif; ?>
        </form>
        
        <p><a href="eventMagView.php" class="goBack">Back to event management</a></p>
    </div>
</main>