<?
include('classes/class_currency_convertor.php');
$currency = new currency_convertor;

if(isset($_GET['cost']) && isset($_GET['origin_currency']) && isset($_GET['destination_currency'])) {
	$cost = $_GET['cost'];
	$origin_currency = $_GET['origin_currency'];
	$destination_currency = $_GET['destination_currency'];
} 


echo $currency->convert($cost, $origin_currency, $destination_currency);

?>