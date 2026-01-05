<?php
session_start();
session_destroy();

// balik ke halaman utama website
header("Location: index.php");
exit;
