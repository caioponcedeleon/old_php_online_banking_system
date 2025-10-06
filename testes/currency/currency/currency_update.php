<?
include('classes/class_currency_convertor.php');
$currency = new currency_convertor;

$currency->update_rates();
?>