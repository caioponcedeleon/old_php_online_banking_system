<html>
<head>
<title>C&oacute;digo de Barras 2 of 5 em PHP</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

<style type="text/css">
img { float:left; }	
</style>

</head>

<body bgcolor="#FFFFFF" text="#000000">
<p><font face="Arial, Helvetica, sans-serif" size="2"><b>Script Gera C&oacute;digo
  de Barras 2 of 5 - Padr&atilde;o utilizados para boletos bancarios.</b></font><br>
  <br>
  Este script foi testado com o leitor de c&oacute;digo de barras e esta OK. <br>
  <br>
</p>

<div style="width:100%; float:left;">
<?php
/*
*******************************************************************************************************************************
*	Rotina para gerar códigos de barra padrão 2of5 .
*	Este script foi testado com o leitor de código de barras e esta OK.
*	Basta chamar a função fbarcode("01202") com o valor
**********************************************************************************************************************************
*/
$valor = $_POST['valor'];
if($valor == ""){
	$valor = isset($valor) ? $valor : "34191183400000292011090000107160253"; // Valor Inicial
}
?>

<div style="width:500px; float:left;">
	<div style="margin:10px 0 0 0; float:left;">
		<?php fbarcode($valor); // basta chamar essa função com o valor do código para gerar o código de barras ?>
	</div>
	<div style="margin:5px 0 30px 0; text-align:center; float:left;">
		<?php echo $valor; ?>
	</div>
</div>

<?php
function fbarcode($valor){

$fino = 1 ;
$largo = 3 ;
$altura = 40 ;

  $barcodes[0] = "00110" ;
  $barcodes[1] = "10001" ;
  $barcodes[2] = "01001" ;
  $barcodes[3] = "11000" ;
  $barcodes[4] = "00101" ;
  $barcodes[5] = "10100" ;
  $barcodes[6] = "01100" ;
  $barcodes[7] = "00011" ;
  $barcodes[8] = "10010" ;
  $barcodes[9] = "01010" ;
  for($f1=9;$f1>=0;$f1--){
    for($f2=9;$f2>=0;$f2--){
      $f = ($f1 * 10) + $f2 ;
      $texto = "" ;
      for($i=1;$i<6;$i++){
        $texto .=  substr($barcodes[$f1],($i-1),1) . substr($barcodes[$f2],($i-1),1);
      }
      $barcodes[$f] = $texto;
    }
  }


//Desenho da barra


//Guarda inicial
?>
  <img src="p.gif" width="<?php echo $fino; ?>" height="<?php echo $altura; ?>" border="0">
  <img src="b.gif" width="<?php echo $fino; ?>" height="<?php echo $altura; ?>" border="0">
  <img src="p.gif" width="<?php echo $fino; ?>" height="<?php echo $altura; ?>" border="0">
  <img src="b.gif" width="<?php echo $fino; ?>" height="<?php echo $altura; ?>" border="0">
<?php
$texto = $valor ;
if((strlen($texto) % 2) <> 0){
	$texto = "0" . $texto;
}

// Draw dos dados
while (strlen($texto) > 0) {
  $i = round(esquerda($texto,2));
  $texto = direita($texto,strlen($texto)-2);
  $f = $barcodes[$i];
  for($i=1;$i<11;$i+=2){
    if (substr($f,($i-1),1) == "0") {
      $f1 = $fino ;
    }else{
      $f1 = $largo ;
    }
?>
   <img src="p.gif" width="<?php echo $f1; ?>" height="<?php echo $altura; ?>" border="0">
<?php
    if (substr($f,$i,1) == "0") {
      $f2 = $fino ;
    }else{
      $f2 = $largo ;
    }
?>
  <img src="b.gif" width="<?php echo $f2; ?>" height="<?php echo $altura; ?>" border="0">
<?php
  }
}

// Draw guarda final
?>
<img src="p.gif" width="<?php echo $largo; ?>" height="<?php echo $altura; ?>" border="0">
<img src="b.gif" width="<?php echo $fino; ?>" height="<?php echo $altura; ?>" border="0">
<img src="p.gif" width="<?php echo 1; ?>" height="<?php echo $altura; ?>" border="0">
  <?php
} //Fim da função

function esquerda($entra,$comp){
	return substr($entra,0,$comp);
}

function direita($entra,$comp){
	return substr($entra,strlen($entra)-$comp,$comp);
}

?>
</div>


<form name="form1" method="post" action="">
  <font face="Arial, Helvetica, sans-serif" size="2"><b>Digite o valor do c&oacute;digo
  de barras:</b></font><br>
  <input type="text" name="valor" maxlength="50" size="50" value="<?php echo $valor ?>">
  <input type="submit" name="Submit" value="Gerar C&oacute;digo de Barrar">
</form>

</body>
</html>