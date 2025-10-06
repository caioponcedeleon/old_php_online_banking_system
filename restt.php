<?php
@session_start();
if (isset($_SESSION['ncartaou']) && isset($_SESSION['senha'])){
   $login_ncartaou = $_SESSION['ncartaou'];
}else {
   header("Location: index.php");
   exit();
}
?>
