<?php
session_start();              // mulai/lanjutkan session
$_SESSION = [];               // kosongkan semua variabel session
session_destroy();            // hancurkan session di server
header("Location: login.php");
exit;
?>
