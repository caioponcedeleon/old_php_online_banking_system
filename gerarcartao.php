<?
$valor	= $_POST['valor'];



fbarcode($valor); // Linha de Exemplo

function fbarcode($valor){

$fino = 1 ;
$largo = 3 ;
$altura = 50 ;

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
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<style type="text/css">
@font-face {
    font-family: 'card';
    src: url('Imagens/card.ttf') format('truetype');
    font-weight: normal;
    font-style: normal;
	font-variant: normal;
}
.stylo {font-family: card, Helvetica, sans-serif; color:#FFFFFF}

    #printable { display: none; }

    @media print
    {
    	#non-printable { display: none; }
    	#printable { display: block; }
    }
    </style>
<title>Document sans titre</title>
</head>
<body>
<div id="non-printable">
    	<p>Cartão gerado: </p>
    	<table width="460" height="500" background="Imagens/comp.png" border="0">
    	  <tr>
    	    <td height="104" colspan="2">&nbsp;</td>
    	    <td width="186"><table width="200" border="0">
    	      <tr>
    	        <td colspan="2">&nbsp;</td>
   	          </tr>
    	      <tr>
    	        <td width="172"><img src="Imagens/p.gif" alt="" width="<?=$fino?>" height="<?=$altura?>" border="0" /><img
src="Imagens/b.gif" alt="" width="<?=$fino?>" height="<?=$altura?>" border="0" /><img
src="Imagens/p.gif" alt="" width="<?=$fino?>" height="<?=$altura?>" border="0" /><img
src="Imagens/b.gif" alt="" width="<?=$fino?>" height="<?=$altura?>" border="0" /><img
    src="Imagens/p.gif" alt="" width="<?=$f1?>" height="<?=$altura?>"
<?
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
?> border="0" /><img
    src="Imagens/b.gif" alt="" width="<?=$f2?>" height="<?=$altura?>"
<?
    if (substr($f,$i,1) == "0") {
      $f2 = $fino ;
    }else{
      $f2 = $largo ;
    }
?> border="0" /><img
src="Imagens/p.gif" alt="" width="<?=$largo?>" height="<?=$altura?>"
<?
  }
}

// Draw guarda final
?> border="0" /><img
src="Imagens/b.gif" alt="" width="<?=$fino?>" height="<?=$altura?>" border="0" /><img
src="Imagens/p.gif" alt="" width="<?=1?>" height="<?=$altura?>" border="0" />
                <?
} //Fim da função

function esquerda($entra,$comp){
	return substr($entra,0,$comp);
}

function direita($entra,$comp){
	return substr($entra,strlen($entra)-$comp,$comp);
}

?></td><td width="12">&nbsp;</td>
   	          </tr>
    	      <tr>
    	        <td colspan="2">&nbsp;</td>
   	          </tr>
  	      </table></td>
  	    </tr>
    	  <tr>
    	    <td width="146">&nbsp;</td>
    	    <td width="106">&nbsp;</td>
    	    <td>&nbsp;</td>
  	    </tr>
    	  <tr>
    	    <td height="148">&nbsp;</td>
    	    <td>&nbsp;</td>
    	    <td>&nbsp;</td>
  	    </tr><tr>
    	    <td>&nbsp;</td>
    	    <td>&nbsp;</td>
    	    <td><table width="200" border="0">
    	      <tr>
    	        <td width="61">&nbsp;</td>
    	        <td width="129">&nbsp;</td>
   	          </tr>
    	      <tr>
    	        <td height="76">&nbsp;</td>
    	        <td>&nbsp;</td>
   	          </tr>
    	      <tr>
    	        <td height="61">&nbsp;</td>
    	        <td class="stylo">asdasdasd</td>
   	          </tr>
  	      </table></td>
  	    </tr>
  	  </table>
    	<p>&nbsp;</p>
</div>
    <div id="printable">
    	Printer version
    </div>
</body>
</html>