<?php
include('headclient.php');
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
<td colspan="4" class="text1"><h1>Suas conquistas</h1>
<h3>Aqui você pode ver todas as suas conquistas!</h3></td>
 </tr>
<tr>
<td width="5%" rowspan="3">&nbsp;</td>
<td width="40%"><table align="center" width="200" border="0">
<?php

$query_conq = "SELECT * FROM vouchers WHERE ncartao = ? ORDER BY data";
$stmt_conq= $mysqli->prepare($query_conq);
$stmt_conq->bind_param('i', $login_ncartaou);
$stmt_conq->execute();
$res_conq = $stmt_conq->get_result();
$numm = $res_conq->num_rows;
$i = 0;
?>
<td colspan="12" class="text1" align="center">
  Você possui atualmente <b><?php echo "$numm"; ?></b> conquistas
</td>
<?php
while($conquistos = $res_conq->fetch_array()){

$nomconq = $conquistos['nome'];
$linkconq= $conquistos['link'];
$infoconq= $conquistos['info'];
$valorconq = $conquistos['valor'];

if($i == 0){
echo"<tr>";
}
echo "<td><img src='Imagens/conquistas/$linkconq.gif' title='$nomconq - $infoconq - F$ $valorconq' /></td>";
	 $i++;
if($i == 12){
$i = 0;
echo"</tr>";
}
}
if($i ==1){
echo "<td></td><td></td></tr>";
}
if($i ==2)
{
echo "<td></td></tr>";
}
 ?>
</table></td>
<td width="5%" rowspan="3">&nbsp;</td>
</tr>
<tr>
<td height="24">&nbsp;</td>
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
</body>
</html>