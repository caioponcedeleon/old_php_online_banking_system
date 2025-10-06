<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Pagamento</title>

<style type="text/css">
.texto1 {
	font-family: Verdana, Geneva, sans-serif;
	text-align: center;
}
.texto1 strong {
	font-family: Verdana, Geneva, sans-serif;
	text-align: center;
}
.texto1 a {
	text-align: center;
}
</style>
</head>
<body>
<?php
include('conectar.php');
require_once("moca.php"); 

$ncartao		 = $_POST['ncartao'];
$senha			 = $_POST['senha'];
$codigo			 = $_POST['codigo_produto'];
$data			 = $_POST['data'];
$quant			 = $_POST['quant'];
$nada			 = "";
//---- Infos cartao
$query_cartao = "select * from usuarios where ncartao = '$ncartao' AND senha = '$senha'";
                        $rs_cartao	= mysql_query($query_cartao);
                        $infocartao	= mysql_fetch_array($rs_cartao);
                        
                        $credito	= $infocartao['credito'];
						$enter		= $infocartao['enter'];
						
if($enter != ""){
//---- Fim Infos cartao / Infos produto
$query_produto = "select * from produtos where codigo = '$codigo'";
                        $rs_produto = mysql_query($query_produto);
                        $infoproduto  = mysql_fetch_array($rs_produto);
                        
                        $preco	 = $infoproduto['preco'];
						$produto = $infoproduto['produto'];
//---- Fim Infos produto

$creditmul = "$preco"*"$quant";
$creditfim = "$credito"-"$creditmul";
$produta   = $quant." ".$produto." - Na Bomboni&egrave;re Kinohaus";

if("$creditfim"<0){
	echo "Você não tem crédito o suficiente para concluir esta compra!";
}else{

include('conectaqueries.php');
$db-> setSQL("UPDATE usuarios SET credito = '$creditfim' WHERE senha = '$senha' AND ncartao = '$ncartao'"); 
$db-> setSQL("INSERT INTO registros VALUES (NULL,'$ncartao','$produta','$credito','$preco','$creditfim','$data')"); 
echo $db-> mQuery() ? "" : $db-> getErr(); 
	mysql_close($conexao);


}


?>
<table align="center" background="Imagens/backpayed.png" width="681 " height="452" border="0">
  <tr>
    <td height="111"><h1 class="texto1"><strong>Compra efetuada com sucesso!</strong></h1></td>
  </tr>
  <tr>
    <td height="205"><table align="center" width="200" border="0">
  <tr>
    <td class="texto1">Você comprou: </td>
    <td class="texto1"><? echo "$produto"; ?> (x<? echo "$quant"; ?>)</td>
  </tr>
  <tr>
    <td class="texto1">Saldo total:</td>
    <td class="texto1">F$ <? echo "$creditfim"; ?></td>
  </tr>
  <tr>
    <td height="38" colspan="2" class="texto1"></td>
  </tr>
</table></td>
  </tr>
  <tr>
    <td class="texto1"><a href="comprar.php">Clique aqui para voltar às compras</a></td>
  </tr>
</table>
<p class="texto1"><br />
  <br>
</p>
  <? }else{
	?>
    
    <table align="center" background="Imagens/backpayed.png" width="681 " height="452" border="0">
  <tr>
    <td height="111"><h1 class="texto1">&nbsp;</h1></td>
  </tr>
  <tr>
    <td height="136"><span class="texto1">
<h1>Senha e/ou Número do Cartão está(ão) errado(s)!</h1>
</span>
<p class="texto1">  <a href="comprar.php">Clique aqui para voltar</a>
</p>
</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>
<?
}
?>
</body></html>