<?php
session_start();
if($_SESSION['level'] != 0){
    header("Location: login.php");
}
echo "Selamat datang Admin";
?>
<br>
<a href="logout.php">Logout</a>
