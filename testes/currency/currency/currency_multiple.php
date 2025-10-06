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
#cost {color: #FF6600; font-size: 28px; font-weight:bold; position:absolute; top:168px; left:450px}
#target {position:absolute; top:175px; left:610px}
#product {width:799px; height:409px; background:#FFFFFF url(images/bg.jpg) no-repeat}
</style>

<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.6.2/jquery.min.js"></script>
<script type="text/javascript">

$(document).ready(function() {

	$("#target").change(function() {
		
		// Get the original Currency Code and original Cost from the select box option.

		currency = ($('#target').val());
		c = currency.split("|"); 
		
		// Someone clicked the Select Currency option.

		if(c == 'default')
		return;

		// var currency should give us 
		// original currency code | destination currency code | cost to convert:
		// GBP|ZAR|2140

		url = "http://www.planetphp.co.uk/currency/ajax_currency.php";

		// Make an ajax request

  		$.ajax({  			
			url: url,
			cache: false,
  			data: "origin_currency=" + c[0] + "&destination_currency=" + c[1] + "&cost=" + c[2],
			success: function(data) { 
		
    			$('.result').html(data);
    			$("#cost").html(data);			
    
  			}

		});
	});
});

</script>

</head>

<body>

<?
print $currency->convert_multiple(2140, 'GBP', 'AUD|EUR|CAD|INR|HRK|JPY|KRW|RON|ZAR');
?>

<div id="product"></div>

</body>

</html>
