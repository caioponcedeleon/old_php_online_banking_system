<?
$moca = $_GET['moca'];
$ch = curl_init('../barcode.php');
$fp = fopen('sopa/flower.png', 'wb');
curl_setopt($ch, CURLOPT_FILE, $fp);
curl_setopt($ch, CURLOPT_HEADER, 0);
curl_exec($ch);
curl_close($ch);
fclose($fp);
?>