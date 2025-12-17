<?php
session_start();

include 'config/Database.php';
include 'class/User.php';

$db = new Database();
$user = new User($db->conn);

$username = $_POST['username'];
$password = $_POST['password'];

$result = $user->login($username, $password);

if(mysqli_num_rows($result) > 0){
    $data = mysqli_fetch_assoc($result);

    $_SESSION['username'] = $data['username'];
    $_SESSION['level']    = $data['level'];

    if($data['level'] == 0){
        header("Location: admin.php");
    } else {
        header("Location: user.php");
    }
} else {
    echo "Login gagal";
}
?>
