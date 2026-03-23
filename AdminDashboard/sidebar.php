<?php

/*
 * Author@ Navjodh Singh Kundan, T00731715
 * This page displays the sidebar for admin page.
 */

?>

<main>
    
    <link rel="stylesheet" href="../UIstyling/dashboardCSS.css">
    
    <div class="sidebar">
        <div class="logo">
            <img src="../../Images/companyImages/logo.png" alt="logo"><p>EventManagement</p>
            <br>
        </div>

        <div class="menu">
            <ul>
                <a href="../Dashboard/adminDashboardView.php"><li>Dashboard</li></a>
                <a href="../EventManagement/eventMagView.php"><li>Event Management</li></a>
                <a href="../UserManagement/userMagView.php"><li>User Management</li></a>
                <a href="../AccountSettings/accountSettingView.php"><li>Account Settings</li></a>
                <a href="../../SignupAndLogin/views/Logout.php"><li>Logout</li></a>
            </ul>
        </div>
    </div>
</main>