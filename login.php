<?php
session_start();
$host = "localhost";         // because XAMPP runs the server locally
$user = "root";          // default username for XAMPP's MySQL
$pwd = "";              // default password is empty in XAMPP
$sql_db = "user";  // replace with the actual name of your database

$conn = @mysqli_connect ($host, $user, $pwd, $sql_db);
        if ($conn)
        {
            $query = "SELECT * FROM user";
            $result = mysqli_query($conn, $query);
            if($result)
                {
                    while ($row = mysqli_fetch_assoc($result)) {
                    $username = $row['username'];
                    $password = $row['password'];
                    $email = $row['email'];
                    if ($username == 'Jay Shen' && $password == '106627832') {
                        $_SESSION['username'] = $username;
                        $_SESSION['email'] = $email;
                        header('Location: profile.php');
                        } 
                        else {
                        echo "Invalid login. <a href='login.php'>Try again</a>";
                        }
                    }
                }
            else
                {
                echo "Credentials are wrong.";
                }
        }
        else
            echo "<p>Unable to connect to the db.</p>";
?>