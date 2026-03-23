<?php

/*
 * Author@ Navjodh Singh Kundan, T00731715
 * This php file distroys all the sessions and logouts the user from their account.
 */

session_start();
session_unset();
session_destroy();
header("Location: LoginSignup.php");
exit();
