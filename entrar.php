<?php
include("conectar.php");

$ncartaou   = $_POST['ncartao'];
$senha      = $_POST['senha'];

//==== Originally programmed in July 2013 (mysql_connect) // Updated in October 2025 (mysqli)
$sql_logar = "SELECT enter FROM usuarios WHERE ncartao = ? AND senha = ?";
$stmt_logar= $mysqli->prepare($sql_logar);
$stmt_logar->bind_param("ss", $ncartaou, $senha);
$stmt_logar->execute();
$result_lg = $stmt_logar->get_result();

$num_logar = $result_lg->num_rows;

if ($num_logar == 0){
echo '
<table align="center" background="Imagens/backpayed.png" width="681 " height="452" border="0">
<tr>
<td height="111" align="center"><h1 class="texto1"><strong><font face="Verdana, Geneva, sans-serif">Ocorreu um erro!</font></strong></h1></td>
</tr>
<tr>
<td height="205" align="center"><font face="Verdana, Geneva, sans-serif">Parece que ou o seu n&uacute;mero de cart&atilde;o ou sua senha est&atilde;o errados</font></td>
</tr>
<tr>
<td class="texto1" align="center"><font face="Verdana, Geneva, sans-serif"><a href="javascript:window.close()">Clique aqui para voltar</font></td>
</tr>
</table>
'; 
}else{
$infocartao = $result_lg->fetch_array();
$enter	= $infocartao['enter'];

session_start();
$_SESSION['ncartaou']   = $ncartaou;
$_SESSION['senha']      = $senha;

if($enter != 1){
header("Location: configconta.php");
}else{
header("Location: cliente.php");
}
}
?>