<?php

/*
 * Author@ Navjodh Singh Kundan, T00731715
 * This file displays the head of the page and all the necessary information.
 */

include 'headAndSideBackend.php';

$backEnd = new headAndSideBackend();
$result = $backEnd->getUserPhoto($_SESSION['userID']);
$imageName = $result['imageLocation'];
if(empty($imageName)){
    $imageName = "defaultUserImage1234.png";
}
$getUserName = $backEnd->getUserName($_SESSION['userID']);
$userName = $getUserName['name'];
?>

<main>
    
    <link rel="stylesheet" href="../UIstyling/dashboardCSS.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <div class="header">
        <div class="profile">
            <img src="../../Images/userImages/<?php echo $imageName ?>" alt="User">
            <div class="name"><?php echo $userName ?></div>
        </div>
    </div>
</main>