<?php
session_start();

/**
 * Check if user is logged in
 * @param string|array $required_role Optional role(s) allowed
 */
function checkSession($required_role = null)
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../index.php");
        exit;
    }

    if ($required_role) {
        $user_role = $_SESSION['role'] ?? '';
        $allowed = is_array($required_role) ? in_array($user_role, $required_role) : ($user_role === $required_role);

        if (!$allowed) {
            // Redirect unauthorized users to their respective dashboard or login
            header("Location: ../index.php?error=unauthorized");
            exit;
        }
    }
}

/**
 * Check if user is logged in
 * @return bool
 */
function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

/**
 * Logout user
 */
function logout()
{
    session_destroy();
    header("Location: ../index.php");
    exit;
}
?>
