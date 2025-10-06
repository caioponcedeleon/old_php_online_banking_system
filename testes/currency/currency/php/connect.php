<?php

// Make a MySQL Connection
$host="myhost";
$user="myuser";
$password="mypassword";
$db = "mydatabase";

$link = mysql_connect($host,$user,$password);
mysql_select_db($db) or die(mysql_error());

?>