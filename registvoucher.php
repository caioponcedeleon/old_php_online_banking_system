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

$codigoo		 = $_POST['codigoo'];
$tipoo			 = $_POST['tipoo'];

//---- Infos conquista
$query_conqlo = "SELECT * FROM conquistas WHERE id_conq = ?";
$stmt_conqlo  = $mysqli->prepare($query_conqlo);
$stmt_conqlo->bind_param('i', $tipoo);
$stmt_conqlo->execute();
$res_conqlo   = $stmt_conqlo->get_result();

$conquistlo   = $res_conqlo->fetch_array();
                                            
$nome_conq   = $conquistlo['nome'];
$info_conq   = $conquistlo['info'];
$link_conq   = $conquistlo['link'];
$vale_conq   = $conquistlo['vale'];

$query_insert = "INSERT INTO vouchers (nome, link, info, valor, codigo) VALUES (?, ?, ?, ?, ?)";
$stmt_insert  = $mysqli->prepare($query_insert);
$stmt_insert->bind_param("sssis",
  $nome_conq,
  $link_conq,
  $info_conq,
  $vale_conq,
  $codigoo
);
$stmt_insert->execute();

?>
<table align="center" background="Imagens/backpayed.png" width="681 " height="452" border="0">
<tr>
<td height="111"><h1 class="texto1"><strong>Voucher adicionado com sucesso!</strong></h1></td>
</tr>
<tr>
<td height="205">&nbsp;</td>
</tr>
<tr>
<td class="texto1"><a href="cliente.php">Clique aqui para voltar à página do cliente</a></td>
</tr>
</table>
<p class="texto1"><br />
<br>
</p>
</body></html>