<?php
include('headclient.php');

$id_mensagem = $_GET['id'];

$query_mensnl = "SELECT * FROM mensagens WHERE id_mensagem = ?";
$stmt_mensnl  = $mysqli->prepare($query_mensnl);
$stmt_mensnl->bind_param('i', $id_mensagem);
$stmt_mensnl->execute();
$res_mensl  = $stmt_mensnl->get_result();
$nmensagemnl= $res_mensl->num_rows;
$mensagem   = $res_mensl->fetch_array();

$id_mensagem = $mensagem['id_mensagem'];
$remet_mens  = $mensagem['remetente'];
$data_mens   = $mensagem['data'];
$titulo_mens = $mensagem['titulo'];
$destinato	 = $mensagem['destinatario'];
$mens_mens	 = $mensagem['mensagem'];

if($adm != 1){
	header("Location: cliente.php");
}else{
	//=== UPDATE THE STATUS OF THE EMAIL TO "READ" (1)
  $query_update = "UPDATE mensagens SET lido = '1' WHERE id_mensagem = ?";
  $stmt_update  = $mysqli->prepare($query_update);
  $stmt_update->bind_param(
    "i",
    $id_mensagem
  );
  $stmt_update->execute();
?>
<table width="100%" height="100%" cellpadding="0" cellspacing="0" border="0">
  <tr>
<td width="5%">&nbsp;</td>
<td bgcolor="#FFFFFF" width="90%">&nbsp;</td>
<td width="5%">&nbsp;</td>
  </tr>
  <tr>
<td height="211">&nbsp;</td>
<td bgcolor="#FFFFFF">
  <table width="100%" cellspacing="10" border="0">
  <tr>
<td colspan="4" class="text1"><h1><?php echo "$titulo_mens"; ?></h1>
  <h3>De: <?=$remet_mens; ?></h3></td>
 </tr>
  <tr>
<td width="5%" rowspan="3">&nbsp;</td>
<td width="40%" class="text1"><?=$mens_mens; ?></td>

<td width="5%" rowspan="3">&nbsp;</td>
  </tr>
  <tr>

<td height="24" class="text1">Enviada: <?=$data_mens; ?> | <a href="caixadeentradaadm.php" style="text-decoration:none; color:#000;">Voltar à Caixa de Entrada</a></td>

  </tr>
 
</table></td>

<td width="5%" rowspan="3">&nbsp;</td>
  </tr>
  <tr>

<td height="24" class="text1">&nbsp;</td>

  </tr>
 
</table></td>
<td>&nbsp;</td>
  </tr>
  <tr>
<td>&nbsp;</td>
<td bgcolor="#FFFFFF">&nbsp;</td>
<td>&nbsp;</td>
  </tr>
</table>
<?php } ?>
</body>
</html>