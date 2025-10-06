<?php

$valor = $_POST['valor'];
if($valor == ""){
	$valor = isset($valor) ? $valor : "34191183400000292011090000107160253"; // Valor Inicial
}
 fbarcode($valor); // basta chamar essa função com o valor do código para gerar o código de barras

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