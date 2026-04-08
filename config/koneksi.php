<?php
$conn = new mysqli("localhost","root","","wartakita");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if(session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('isLogin')){
    function isLogin(){
        return isset($_SESSION['user']);
    }
}

if (!function_exists('isAdmin')){
    function isAdmin(){
        return isLogin() && $_SESSION['user']['user_type']=="Admin";
    }
}

if (!function_exists('isPenulis')){
    function isPenulis(){
        return isLogin() && $_SESSION['user']['user_type']=="Penulis";
    }
}
?>