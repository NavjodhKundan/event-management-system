<?php

/*
 * Author@ Navjodh Singh Kundan, T00731715
 * This frontend page allows user to edit/update an existing event.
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
if(isset($_GET['eventID'])){
    $eventID = $_GET['eventID'];
}
$data = $controller->getEventInformation($eventID);
$info = $data->fetch(PDO::FETCH_ASSOC);
$imageName = $controller->getEventImage($eventID);
$getImageName = $imageName->fetch(PDO::FETCH_ASSOC);
if($getImageName){
    $name = $getImageName['imageName'];
} else {
    $name = "defaultEventImage1234.jpg";
}
?>

<main>
    <link rel="stylesheet" href="../../UIstyling/dashboardCSS.css">
    <div class="mainContent">
        <h2>Edit Event</h2>
        
        <form method="POST" class="eventImage" action="eventMagController.php?action=changeEventPhoto&eventID=<?= $info['eventID']; ?>" 
              enctype="multipart/form-data">
            <img src="../../Images/eventImages/<?= $name ?>" alt="Image"><br>
            <input type="file" name="profilePhoto" required><br>
            <button type="submit">Change Photo</button><br>
            <?php if(isset($_GET['allowType'])): ?>
                <p>Only .jpg, .jpeg, .png allowed.</p>
            <?php elseif(isset($_GET['sizeIssue'])):?>
                <p>Size too big. Size should be less than 2MB.</p>
            <?php elseif(isset($_GET['unsuccessful'])):?>
                <p>Error changing profile photo. Please try again.</p>
            <?php elseif(isset($_GET['noImage'])):?>
                <p>No image found...</p>
            <?php endif; ?>
        </form>
        
        <form method="post" class="editEvent" action="eventMagController.php?action=updateEvent">
            <input type="hidden" name="eventID" value="<?= $info['eventID']; ?>">
            
            <input type="text" name="title" value="<?= $info['title']; ?>" required><br>
            
            <input type="text" name="category" value="<?= $info['category']; ?>" required><br>
            
            <textarea row="5" col="30" name="description" required><?= $info['description']; ?></textarea><br>
            
            <input type="date" name="date" value="<?= $info['eventDate']; ?>" required><br>
            
            <input type="time" name="time" value="<?= $info['eventTime']; ?>" required><br>
            
            <input type="text" name="location" value="<?= $info['location']; ?>" required><br>
            
            <button type="submit">Update Event</button>
            
            <?php if(isset($_GET['success'])): ?>
                <p>Event updated.</p>
            <?php elseif(isset($_GET['unsuccess'])):?>
                <p>Error updating event.</p>
            <?php endif; ?>
        </form>
        <p><a href="updateEvent.php" class="goBack">Back to event management page</a></p>
    </div>
</main>