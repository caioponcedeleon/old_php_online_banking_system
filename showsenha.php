<?php
  include('restt.php');
  include('conectar.php');

  $query_conta  = "SELECT * FROM usuarios WHERE ncartao = ?";
  $stmt_query   = $mysqli->prepare($query_conta);
  $stmt_query->bind_param('i', $login_ncartaou);
  $stmt_query->execute();
  $result_query = $stmt_query->get_result();

  $infoconta    = $result_query->fetch_array();
                          
  $nome	  = $infoconta['nome'];
  $emaili	= $infoconta['intermail'];
  $nu1	  = $infoconta['n1'];
  $nu2	  = $infoconta['n2'];
  $nu3	  = $infoconta['n3'];
  $nu4	  = $infoconta['n4'];
  $tipo	  = $infoconta['tipo'];
  $credit	= $infoconta['credito'];
  $endere	= $infoconta['endereco'];
  $estado	= $infoconta['estado'];
  $pais	  = $infoconta['pais'];
  $idade	= $infoconta['idade'];
  $adm	  = $infoconta['adm'];
  $enter  = $infoconta['enter'];
  $normal = "normal";

  if($adm != 1){
    header("Location: cliente.php");
  }

  $ida = $_GET['id'];

  $query_list = "SELECT * FROM usuarios WHERE id = ?";
  $stmt_list  = $mysqli->prepare($query_list);
  $stmt_list->bind_param("i", $ida);
  $stmt_list->execute();
  $res_list   = $stmt_list->get_result();
  $listar     = $res_list->fetch_array();
        
  $contado    = $listar['ncartao']; 
  $senhado    = $listar['senha'];
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Document sans titre</title>
<style type="text/css">
.textto {
	font-family: Verdana, Geneva, sans-serif;
}
</style>
</head>

<body>
<table width="200" border="0">
  <tr>
    <td width="74" class="textto">Id:</td>
    <td width="110" class="textto"><?=$ida; ?></td>
  </tr>
  <tr>
    <td class="textto">N&deg; do Cartão:</td>
    <td class="textto"><?=$contado; ?></td>
  </tr>
  <tr>
    <td class="textto">Senha:</td>
    <td class="textto"><?=$senhado; ?></td>
  </tr>
  <tr>
    <td colspan="2" align="center"><input type="button" value="Fechar" onclick="FecharJanela();" /></td>
  </tr>
</table>
<script type='text/javascript'>
<!--
function FecharJanela() 
{
ww = window.open(window.location, "_self");
ww.close();
} 
-->
</script>
</body>
</html>