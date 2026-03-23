<?php

/*
 * Author@ Navjodh Singh Kundan, T00731715
 * This file is front end that takes data from user
 */

session_start();

include '../sidebar.php';
include '../header.php';
include 'accountSettingController.php';

if (!isset($_SESSION['userID'])){
    header("Location: ../../SignupAndLogin/views/LoginSignup.php");
    exit();
}

$view = new accountSettingController();
$user = $view->getUserInformation();
$role = $view->role;
$userImage = $view->getUserImage($_SESSION['userID']);
if(empty($userImage)){
    $userPhoto = "defaultUserImage1234.png";
} else {
    $userPhoto = $userImage['imageLocation'];
}
?>

<main>
    <link rel="stylesheet" href="../../UIstyling/dashboardCSS.css">
    <div class="mainContent">
        <h2>Account Setting</h2>
        <form method="POST" class="accountImage" action="accountSettingController.php?action=changeUserPhoto" enctype="multipart/form-data">
            <img src="../../Images/userImages/<?= $userPhoto ?>" alt="User"><br>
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
                
        <h3>User Info</h3>
        <form method='POST' class="actSetting" action="accountSettingController.php?action=updateProfile" enctype="multipart/form-data">
            <label>User ID</label><br>
            <input type="text" name="userID" value="<?php echo $user['userID'] ?>" readonly><br>
            
            <label>Full Name</label><br>
            <input type="text" name="fullName" value="<?php echo $user['name'] ?>" required><br>
            
            <label>Email</label><br>
            <input type="text" name="email" value="<?php echo $user['email'] ?>" required><br>
            
            <label>Account Role</label><br>
            <input type="text" name="role" value="<?php echo $role ?>" readonly><br>
            
            <button type="submit">Update Profile</button>
            
            <?php if(isset($_GET['success'])): ?>
                <p>Profile updated successfully.</p>
            <?php elseif(isset($_GET['failed'])):?>
                <p>Error updating profile.</p>
            <?php endif; ?>
        </form>
        
        <h3>Change Password</h3>
        <form method="POST" class="passChange" action="accountSettingController.php?action=updatePassword">
            <input type="password" name="newPassword" placeholder="New Password" required><br>
            <input type="password" name="confirmPassword" placeholder="Repeat Password" required><br>
            <button type="submit">Change Password</button>
            <?php if(isset($_GET['updated'])): ?>
                <p>Password updated successfully.</p>
            <?php elseif(isset($_GET['error'])):?>
                <p>Error updating password.</p>
            <?php endif; ?>
        </form>
    </div>
</main>