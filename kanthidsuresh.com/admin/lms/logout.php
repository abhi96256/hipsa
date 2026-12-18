<?php 
session_start();
unset ($_SESSION["variable1"]);
header("Location: https://mudgiltech.com/lms/");
?>