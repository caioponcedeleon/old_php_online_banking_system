<?php
$dataHora = date("d/m/Y H:i:s");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Comprar</title>
<style type="text/css">
.mon {
	text-align: center;
}
#form1 table tr td {
	text-align: center;
	font-family: Verdana, Geneva, sans-serif;
}
#form1 table tr td table tr td {
	font-family: Verdana, Geneva, sans-serif;
	font-weight: bold;
}
</style>
<script language='JavaScript'>
function SomenteNumero(e){
    var tecla=(window.event)?event.keyCode:e.which;   
    if((tecla>47 && tecla<58)) return true;
    else{
    	if (tecla==8 || tecla==0) return true;
	else  return false;
    }
}
</script>
</head>
<body>
<form id="form1" method="post" action="pagar.php">
<table align="center" background="Imagens/backbut.png" width="360" height="577" border="0">
<tr>
    <td height="22" colspan="4">&nbsp;</td>
  </tr><tr><td height="81" colspan="4"><table align="center" width="300" border="0">
  <tr>
    <td colspan="2">Bombonière Kinohaus</td>
    </tr>
  <tr>
    <td width="50%"><img src="Imagens/Kinohaus - logo.png" width="75" /></td>
    <td width="50%"><img src="Imagens/FlupGovernLogo.png" width="89" /> </td>
    </tr>
  <tr>
    <td>Kinohaus</td>
    <td>Gover&szlig;o dof Cannes Mignoniis</td>
    </tr>
</table>
</td>
  </tr>
  <tr><td width="23">&nbsp;</td><td width="98">Código do produto: </td>
    <td width="200"><input type="text" name="codigo_produto" id="codigo_produto" onkeypress='return SomenteNumero(event)' /></td><td width="21">&nbsp;</td>
  </tr>
  <tr><td>&nbsp;</td>
  <td>Quantidade:<br />(max: 99)</td>
    <td><input name="quant" type="text" id="quant" maxlength="2" onkeypress='return SomenteNumero(event)' /></td><td>&nbsp;</td>
  </tr><tr><td>&nbsp;</td>
  <td>Número do Cartão: </td>
    <td><input name="ncartao" type="text" id="ncartao" maxlength="20" onkeypress='return SomenteNumero(event)' /></td><td>&nbsp;</td>
  </tr>
   <tr><td>&nbsp;</td><td>Senha:</td>
     <td><input name="senha" type="password" id="senha" size="15" maxlength="4" onkeypress='return SomenteNumero(event)' />
      <input name="data" type="hidden" id="data" value="<?php echo $dataHora; ?>" /></td><td>&nbsp;</td>
   </tr>
   <tr>
     <td colspan="4"><input name="comprar" type="submit" class="mon" id="comprar" value="Comprar" /></td>
   </tr><tr>
    <td colspan="4">&nbsp;</td>
  </tr>
</table>
</form>
</body>
</html>