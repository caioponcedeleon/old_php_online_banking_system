<?php
$linka = $_POST['linka'];

if(isset($_FILES['file']['name']) && $_FILES['file']['name']!=='') {
    $ext = substr($_FILES['file']['name'], strpos($_FILES['file']['name'],'.'), strlen($_FILES['file']['name'])-1);     
    $imageName = time().$ext;
    $normalDestination = "sopa/" . $linka . ".gif";
    move_uploaded_file($_FILES['file']['tmp_name'], $normalDestination);
}
?>