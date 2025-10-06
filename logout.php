<?php
session_start();
unset($_SESSION["ncartaou"]);
unset($_SESSION["senha"]);
session_destroy();
header("location: index.php");
?>