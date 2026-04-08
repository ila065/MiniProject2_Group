<?php
// end session and go to login
session_start();
session_destroy();
header("Location: login.php");
?>
