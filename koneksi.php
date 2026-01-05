<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbase = "reta";

$koneksi = mysqli_connect($host, $user, $pass, $dbase);

if (!$koneksi) {
    // Log error tapi jangan die() agar loading page tidak hang
    error_log("Database connection error: " . mysqli_connect_error());
    
    // Jika di setup page, arahkan ke setup.php
    $current_page = basename($_SERVER['SCRIPT_NAME']);
    if ($current_page !== 'setup.php' && !strpos($_SERVER['REQUEST_URI'], 'setup.php')) {
        header('Location: /reta/setup.php');
        exit;
    }
}
?>
