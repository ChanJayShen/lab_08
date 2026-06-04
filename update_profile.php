<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

$host = "localhost";         
$user = "root";          
$pwd = "";              
$sql_db = "user"; 

$conn = @mysqli_connect($host, $user, $pwd, $sql_db);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

$new_email = $_POST['new_email']; 
$current_user = $_SESSION['username'];

$query = "UPDATE user SET email = '$new_email' WHERE username = '$current_user'";

if (mysqli_query($conn, $query)) {
    $_SESSION['email'] = $new_email;
    header('Location: profile.php');
    exit();
} else {
    echo "Error updating email: " . mysqli_error($conn);
}

mysqli_close($conn);
?>