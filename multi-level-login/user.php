<?php
session_start();
if($_SESSION['level'] != 1){
    header("Location: login.php");
}
echo "Selamat datang User";
?>
<br>
<a href="logout.php">Logout</a>
