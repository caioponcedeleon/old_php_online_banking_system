<?php include('headclient.php');
if($adm != 1){
	header("Location: cliente.php");
}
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
<td colspan="4" class="text1"><h1>Caixa de entrada administração
<?php 
$query_mensnl = "SELECT * FROM mensagens WHERE destinatario = 'administracao@bcm.ck' AND lido = '0'";
$stmt_mensnl= $mysqli->prepare($query_mensnl);
$stmt_mensnl->execute();
$res_mensl= $stmt_mensnl->get_result();
$nmensagemnl= $res_mensl->num_rows;

if($nmensagemnl != ""){
?>
<b><a title="Você tem <?=$nmensagemnl; ?> mensagem(ns) não lida(s)" style="text-decoration: none; color: #F00;">(<?php echo "$nmensagemnl"; ?>)</a></b>
<?php }else{ echo ""; } ?> </h1>
<h3><a href="novamensagemadm.php" style="text-decoration:none; color:#000;">Escrever nova mensagem como administração</a></h3>
<h3>Aqui você pode ver todos os emails enviados à administração</h3></td>
</tr>
<tr>
<td width="5%" rowspan="3">&nbsp;</td>
<td width="40%"><table width="100%" cellspacing="3" border="0">
<tr bgcolor="#CCCCCC">
<td class="text1">Remetente</td>
<td class="text1">Assunto</td>
<td class="text1">Data</td>
<td class="text1">Deletar</td>
</tr>
<?php
$query_list = "SELECT * FROM mensagens WHERE destinatario = 'administracao@bcm.ck'";
$stmt_list= $mysqli->prepare($query_list);
$stmt_list->execute();
$res_list = $stmt_list->get_result();
$nmensagem= $res_list->num_rows;

if($nmensagem == 0){
	?>
<tr>
<td colspan="4" bgcolor="#999999" align="center" class="text1">Você não possui mensagens :(</td>
</tr>
<?php }else{
while($listar = $res_list->fetch_array()){
 
$id_mens = $listar['id_mensagem'];
$reme_mens = $listar['remetente'];
$ass_mens	 = $listar['titulo'];
$data_mens = $listar['data'];
$lido_mens = $listar['lido'];

?><tr bgcolor="<?php if($lido_mens == 0){ echo "#666"; }else{ echo "#999"; } ?>">
<td class="text1"><b><a href="lermensagemadm.php?id=<?=$id_mens;?>" style="text-decoration:none; color:#000;"><?php echo "$reme_mens"; ?></a></b></td>
<td class="text1"><b><a href="lermensagemadm.php?id=<?=$id_mens;?>" style="text-decoration:none; color:#000;"><?php echo "$ass_mens"; ?></a></b></td>
<td class="text1"><b><a href="lermensagemadm.php?id=<?=$id_mens;?>" style="text-decoration:none; color:#000;"><?php echo "$data_mens"; ?></a></b></td>
<td class="text1" align="center"><a href="deletmensagemadm.php?id=<?=$id_mens?>" style="text-decoration:none; color:#000;">X</a></td>
</tr><?php } }?>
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
</body>
</html>