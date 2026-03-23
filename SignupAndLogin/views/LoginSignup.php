<?php

/*
 * Author@ Navjodh Singh Kundan, T00731715
 * This php file displays form for login and signup.
 * User can select admin or user to login or create account.
 * Once the user has an account they can login into their account.
 */

session_start();

if (isset($_SESSION['userID'])){
    $roleID = $_SESSION['roleID'];
    if ($roleID == 1){
        header("Location: ../../AdminDashboard/AccountSettings/accountSettingView.php");
        exit();
    } elseif ($roleID == 2) {
        header("Location: ../../UserDashboard/AccountSettings/accountSettingView.php");
        exit();
    }
}

require_once '../controllers/UserController.php';

$controller = new UserController();
$roles = $controller->roles();

?>

<main class="loginSignup">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../UIstyling/main.css">
    <div class="container">
        <div class="form-container">
            <div class="form-box login">
                <h2>Login</h2>
                <form method="post" action="login.php">
                    <div class="input-box">
                        <input type="email" name="email" required>
                        <label>Email</label>
                        <input type="password" name="password" required>
                        <label>Password</label>
                    </div>
                    <select name="role" class="roles">
                        <?php foreach ($roles as $role) { ?>
                            <option name="role" value="<?php echo $role['role']; ?>">
                                <?php echo $role['role']; ?>
                            </option>
                        <?php } ?>
                    </select>
                    <p>Select either admin/user for role.</p>
                    <p>As admin you can manage events and as a customer can register for upcoming events.</p>
                    <button type="submit" class="btn">Login</button>
                    <p>Don't have an account? <a href="#" id="showSignUp">Sign up</a></p>
                </form>
            </div>

            <div class="form-box signup">
                <h2>Sign up</h2>
                <form method="post" action="signup.php">
                    <div class="input-box">
                        <input type="name" name="name" required>
                        <label>Name</label>
                        <input type="email" name="email" required>
                        <label>Email</label>
                        <input type="password" name="password" required>
                        <label>Password</label>
                    </div>
                    <select name="role" class="roles">
                        <?php foreach ($roles as $role) { ?>
                            <option value="<?php echo $role["role"]; ?>" name="role">
                                <?php echo $role["role"]; ?>
                            </option>
                        <?php } ?>
                    </select>
                    <p>Select either admin/user for role.</p>
                    <p>As admin you can manage events and as a customer can register for upcoming events.</p>
                    <button type="submit" class="btn">Sign Up</button>
                    <p>Already have an account? <a href="#" id="showLogin">Login</a></p>
                </form>
            </div>
        </div>
    </div>
    <script src="../../UIstyling/loginSignup.js"></script>
</main>

