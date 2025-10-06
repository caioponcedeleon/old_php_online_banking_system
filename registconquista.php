<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Conquista adicionada</title>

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

//---- Infos conquista
$query_conqlo = "SELECT * FROM vouchers WHERE codigo = ?";
$stmt_conqlo  = $mysqli->prepare($query_conqlo);
$stmt_conqlo->bind_param("s", $codigoo);
$stmt_conqlo->execute();
$res_conqlo   = $stmt_conqlo->get_result();
$conquistlo   = $res_conqlo->fetch_array();
                                            
$nome_conq   = $conquistlo['nome'];
$info_conq   = $conquistlo['info'];
$link_conq   = $conquistlo['link'];
$vale_conq   = $conquistlo['valor'];
$ncaratoco   = $conquistlo['ncartao'];
$dataHora	   = date("d/m/Y H:i:s");
$data    	   = date("d/m/Y");

//---- Infos eu
$query_eu = "SELECT * FROM usuarios WHERE ncartao = ?";
$stmt_eu  = $mysqli->prepare($query_eu);
$stmt_eu->bind_param("i", $login_ncartaou);
$stmt_eu->execute();
$res_eu   = $stmt_eu->get_result();
$infoeu   = $res_eu->fetch_array();
                                                                                        
$credit   = $infoeu['credito'];

$crednew  = "$credit"+"$vale_conq";

if(!empty($ncaratoco)){
echo "<table align='center' background='Imagens/backpayed.png' width='681' height='452' border='0'>
<tr>
<td height='111'><h1 class='texto1'>&nbsp;</h1></td>
</tr>
<tr>
<td height='136'><span class='texto1'>
<h1>Este código já foi utilizado!</h1>
</span>
<p class='texto1'>  <a href='addconquista.php'>Clique aqui para voltar</a>
</p>
</td>
</tr>
<tr>
<td>&nbsp;</td>
</tr>
</table>";
}else{

$query_update_1 = "UPDATE vouchers SET ncartao = ?, data = ? WHERE codigo = ?";
$stmt_update_1  = $mysqli->prepare($query_update_1);
$stmt_update_1->bind_param(
  "sss",
  $login_ncartaou,
  $data,
  $codigoo
);
$stmt_update_1->execute();

$query_update_2 = "UPDATE usuarios SET credito = ? WHERE ncartao = ?";
$stmt_update_2  = $mysqli->prepare($query_update_2);
$stmt_update_2->bind_param(
  "ss",
  $crednew,
  $login_ncartaou
);
$stmt_update_2->execute();

$msg          = "Nova conquista - $nome_conq";

$query_insert = "INSERT INTO registros (ncartao, mensagem, custo, saldo, saldoantes, data) VALUES (?, ?, ?, ?, ?, ?)";
  $stmt_insert  = $mysqli->prepare($query_insert);
  $stmt_insert->bind_param("isiiis",
    $login_ncartaou,
    $msg,
    $vale_conq,
    $crednew,
    $credit,
    $dataHora
  );
  $stmt_insert->execute();

?>
<table align="center" background="Imagens/backpayed.png" width="681 " height="452" border="0">
<tr>
<td height="111"><h1 class="texto1"><strong>Conquista adicionada com sucesso!</strong></h1></td>
</tr>
<tr>
<td height="205" align="center"><table width="281" border="0">
<tr>
<td width="107" class="texto1">Sua nova conquista:</td>
<td width="115" class="texto1"><img src="Imagens/conquistas/<?php echo "$link_conq"; ?>.gif" title="<?php echo "$info_conq"; ?>" /></td>
</tr>
<tr>
<td class="texto1">Você ganhou:</td>
<td class="texto1">F$ <?php echo "$vale_conq"; ?></td>
</tr>
</table></td>
</tr>
<tr>
<td class="texto1"><a href="cliente.php">Clique aqui para voltar à página do cliente</a></td>
</tr>
</table>
<p class="texto1"><br />
<br>
</p>
<?php
}
?>
</body></html>