<?php
// logout.php
session_start();

// Unset all session variables
$_SESSION = array();

// Delete session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy session
session_destroy();

// Clear localStorage via JavaScript and redirect
echo '
<script>
    localStorage.removeItem("username");
    localStorage.removeItem("role");
    window.location.href = "login.php";
</script>';
exit();
?>