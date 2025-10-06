<?php 
include('restt.php');
include('conectar.php');

//==== Originally programmed in July 2013 (mysql_connect) // Updated in October 2025 (mysqli)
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

//---- Conquistas conta
$query_conquu = "SELECT * FROM vouchers WHERE ncartao = ?";
$stmt_conquu  = $mysqli->prepare($query_conquu);
$stmt_conquu->bind_param('i', $query_conquu);
$stmt_conquu->execute();
$result_conquu= $stmt_conquu->get_result();
$nconquistas  = $result_conquu->num_rows;
//---- Fim

if($enter != 1){
  header("Location: configconta.php");
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Banki dof Cannes Mignoniis - Lhe d'argent dof lhe Cachdog</title>
<script language='JavaScript'>
function SomenteNumero(e){
  var tecla=(window.event)?event.keyCode:e.which;   
  if((tecla>47 && tecla<58)){
    return true;
  }else{
    	if (tecla==8 || tecla==0){
        return true;
      }else{
        return false;
      }
  }
}
</script>
<link href="menu_assets/styles.css" rel="stylesheet" type="text/css">
<script src="js/jquery-1.9.0.min.js"></script>
<link rel="stylesheet" type="text/css" href="menu_assets/dd.css" />
<script src="js/jquery.dd.js"></script>
</head>
<body background="Imagens/background.png" leftmargin="0" topmargin="0" rightmargin="0">
<table background="Imagens/background.png" width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="39%"><table width="193" border="0" cellpadding="0" cellspacing="0">
      <tr>
        <td width="16">&nbsp;</td>
        <td width="111"><img src="Imagens/FlupGovernLogo.png" alt="" width="111"></td>
        <td width="66"><strong class="text1">Banki dof<br>Cannes Mignoniis</strong></td>
      </tr>
    </table></td><td width="45%"><h1 class="text1">&laquo; Área do cliente &raquo;</h1></td>
    <td width="15%"><table width="200" border="0" class="borda" background="Imagens/tablas.png">
      <tr>
        <td><strong class="text1">Olá!</strong>
          
            <table width="194" class="borda" border="0">
              <tr>
                <td width="114"><span class="text1">N&deg; do cartão:</span></td>
                <td width="57" rowspan="3" align="center"><span class="text1">
                  <a href="logout.php" style="border:none;"><img title="Sair" src="Imagens/fechar.png" width="35" height="35" /></a>
                </span></td>
                <td width="9" rowspan="2" >&nbsp;</td>
              </tr>
              <tr>
                <td class="text1"><?php echo "$login_ncartaou"; ?></td>
              </tr>
            </table>
          </td>
        </tr>
    </table>
    </td><td>&nbsp;&nbsp;</td>
  </tr>
</table>
<div id='cssmenu'>
  <ul>
   <li class='active'><a href='cliente.php'><span>Cliente</span></a></li>
   <li><a href='faqcard.php'><span>F.A.Q.</span></a></li>
   <li><a href='emblemas.php'><span>Conquistas</span></a></li>
   <li><a href='extrato.php'><span>Extrato</span></a></li>
   <li class='last'><a href='transfer.php'><span>Fazer transferência</span></a></li>
</ul>
</div>