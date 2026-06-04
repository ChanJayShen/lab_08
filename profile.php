<?php
session_start();
if (isset($_SESSION['username'])) {
    echo "Welcome, " . $_SESSION['username'] . ", " .  $_SESSION['email'];
    echo '<form method="post" action="update_profile.php">
        <label for="new_email">Update email:</label>
        <input type="text" name="new_email"><br>
        <input type="hidden" name="token" value="abc123">
        <input type="submit" value="Login">
    </form>';
} else {
    header('Location: login.php');
}
?>