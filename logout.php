<?php
// Start the session at the beginning of the script.
session_start();

// Unset all of the session variables.
$_SESSION = array();

// If the session is managed with cookies, it's a good practice to delete the session cookie.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Finally, destroy the session.
session_destroy();

// Redirect the user to the login page after logging out.
header("Location: loginfront.php");
exit;
?>