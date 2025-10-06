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
include('restt.php');

$ida		 = $_GET['id'];

mysql_query("DELETE FROM vouchers WHERE id_voucher = '$ida'");
	mysql_close($conexao);

?><table align="center" background="Imagens/backpayed.png" width="681 " height="452" border="0">
  <tr>
    <td height="111"><h1 class="texto1"><strong>Voucher excluído com sucesso!</strong></h1></td>
  </tr>
  <tr>
    <td height="205">&nbsp;</td>
  </tr>
  <tr>
    <td class="texto1"><a href="listarvoucher.php">Clique aqui para voltar à página dos vouchers</a></td>
  </tr>
</table>
<p class="texto1"><br />
  <br>
</p><? ; 
?>
</body></html>