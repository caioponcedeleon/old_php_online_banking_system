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
include('restt.php');

$ida		 = $_GET['id'];

//---- Conta
$query_conta  = "SELECT * FROM usuarios WHERE ncartao = ?";
$stmt_query   = $mysqli->prepare($query_conta);
$stmt_query->bind_param('i', $login_ncartaou);
$stmt_query->execute();
$result_query = $stmt_query->get_result();

$infoconta    = $result_query->fetch_array();
                        
$emaili	      = $infoconta['intermail'];
//---- Mensagem
$query_mensnl = "SELECT * FROM mensagens WHERE id_mensagem = ?";
$stmt_mensnl= $mysqli->prepare($query_mensnl);
$stmt_mensnl->bind_param('i', $ida);
$stmt_mensnl->execute();
$res_mensl= $stmt_mensnl->get_result();
$mensagem = $res_mensl->fetch_array();

$destinato	 = $mensagem['destinatario'];
//--- Fim pesquisas
if($destinato != "administracao@bcm.ck"){
	header("Location: cliente.php");
}else{

$query_delete = "DELETE FROM mensagens WHERE id_mensagem = ?";
$stmt_delete  = $mysqli->prepare($query_delete);
$stmt_delete->bind_param('i', $ida);
$stmt_delete->execute();
?>
<table align="center" background="Imagens/backpayed.png" width="681 " height="452" border="0">
<tr>
<td height="111"><h1 class="texto1"><strong>Email excluído com sucesso!</strong></h1></td>
</tr>
<tr>
<td height="205">&nbsp;</td>
</tr>
<tr>
<td class="texto1"><a href="caixadeentrada.php">Clique aqui para voltar à caixa de entrada</a></td>
</tr>
</table>
<p class="texto1"><br />
<br>
</p>
<?php
}
?>
</body></html>