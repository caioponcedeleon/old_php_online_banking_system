<?
include('classes/class_currency_convertor.php');
$currency = new currency_convertor;
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>Currency Conversion</title>

<style type="text/css">
* {font-family:arial}
#cost {color: #FF6600; font-size:40px; font-weight:bold}
</style>

</head>

<body>

<? 
echo "<div id='cost'>";
print $currency->convert(2140, 'GBP', 'USD');
echo "</div>";
?>

</body>

</html>
