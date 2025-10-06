<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Adicionado crédito</title>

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

$ncartaoo		 = (int)$_POST['ncartaoo'];
$quantiaa		 = (int)$_POST['quantiaa'];
$motivo			 = $_POST['motivo'];
$senhaa 		 = (int)$_POST['senhaa'];

//---- Infos eu
$query_eu = "SELECT * FROM usuarios WHERE ncartao = ?";
$stmt_eu  = $mysqli->prepare($query_eu);
$stmt_eu->bind_param("i", $login_ncartaou);
$stmt_eu->execute();
$res_eu   = $stmt_eu->get_result();
$eutlo    = $res_eu->fetch_array();
                                            
$senhao	      = $eutlo['senha'];
$admo	        = $eutlo['adm'];
$dataHora	    = date("d/m/Y H:i:s");

//---- Infos pessoa
$query_pess = "SELECT * FROM usuarios WHERE ncartao = ?";
$stmt_pess  = $mysqli->prepare($query_pess);
$stmt_pess->bind_param("i", $ncartaoo);
$stmt_pess->execute();
$res_pess   = $stmt_pess->get_result();
$infopess   = $res_pess->fetch_array();
                                            
$credit   = (int)$infopess['credito'];

$crednew  = $credit + $quantiaa;

if($admo != 1){
	echo "
  <table align='center' background='Imagens/backpayed.png' width='681' height='452' border='0'>
    <tr>
      <td height='111'><h1 class='texto1'>&nbsp;</h1></td>
    </tr>
    <tr>
      <td height='136'><span class='texto1'>
        <h1>Você não pode fazer esta ação</h1>
        </span>
        <p class='texto1'>  <a href='cliente.php'>Clique aqui para voltar</a>
        </p>
      </td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
  </table>";
}else{
  if($senhao != $senhaa){
    echo "
    <table align='center' background='Imagens/backpayed.png' width='681' height='452' border='0'>
      <tr>
        <td height='111'><h1 class='texto1'>&nbsp;</h1></td>
      </tr>
    <tr>
      <td height='136'><span class='texto1'>
        <h1>A senha digitada está errada!</h1>
        </span>
        <p class='texto1'>  <a href='addcreditos.php'>Clique aqui para voltar</a>
        </p>
      </td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
  </table>";
}else{

  $query_update = "UPDATE usuarios SET credito = ? WHERE ncartao = ?";
  $stmt_update  = $mysqli->prepare($query_update);
  $stmt_update->bind_param("ii", $crednew, $ncartaoo);
  $stmt_update->execute();

  $msg          = "A administra&ccedil;&atilde;o lhe creditou F$  ".$quantiaa." - &quot;".$motivo."&quot;";

  $query_insert = "INSERT INTO registros (ncartao, mensagem, custo, saldo, saldoantes, data) VALUES (?, ?, ?, ?, ?, ?)";
  $stmt_insert  = $mysqli->prepare($query_insert);
  $stmt_insert->bind_param("isiiis",
    $ncartaoo,
    $msg,
    $quantiaa,
    $crednew,
    $credit,
    $dataHora
  );
  $stmt_insert->execute();
?>
<table align="center" background="Imagens/backpayed.png" width="681 " height="452" border="0">
  <tr>
    <td height="111"><h1 class="texto1"><strong>Créditos adicionados com sucesso!</strong></h1></td>
  </tr>
  <tr>
    <td height="205" align="center">
      <table width="281" border="0">
        <tr>
          <td width="107" class="texto1">Cartão creditado:</td>
          <td width="115" class="texto1"><?=$ncartaoo;?></td>
        </tr>
        <tr>
          <td class="texto1">Valor adicionado:</td>
          <td class="texto1">F$ <?=$quantiaa;?></td>
        </tr>
      </table>
    </td>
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
}
?>
</body>
</html>