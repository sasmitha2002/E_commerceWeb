<?php
session_start();
session_destroy();
header("Location: coffeelogin.html");
exit();
?>
