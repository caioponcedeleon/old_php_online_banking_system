<?php 
include('headclient.php');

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
          <td colspan="4" class="text1">
            <h1>Listar vouchers</h1>
            <h3>Aqui você pode ver quantos vouchers ainda estão disponíveis</h3>
          </td>
        </tr>
        <tr>
          <td width="5%" rowspan="3">&nbsp;</td>
          <td width="40%"><table width="100%" cellspacing="3" border="0">
          <tr bgcolor="#CCCCCC">
          <td class="text1">Código</td>
          <td class="text1">Nome</td>
          <td class="text1">Info</td>
          <td class="text1">Link</td>
          <td class="text1">Valor</td>
          <td class="text1">Deletar</td>
        </tr>
        <?php
          $query_list = "SELECT * FROM vouchers WHERE ncartao = ''";
          $stmt_list  = $mysqli->prepare($query_list);
          $stmt_list->execute();
          $res_list   = $stmt_list->get_result();
          
          while($listar = $res_list->fetch_array()){
          
          $ida_vou = $listar['id_voucher'];
          $cod_vou = $listar['codigo'];
          $nom_vou = $listar['nome'];
          $inf_vou = $listar['info'];
          $link_vou= $listar['link'];
          $val_vou = $listar['valor'];

        ?>
        <tr bgcolor="#999999">
          <td class="text1"><?php echo "$cod_vou"; ?></td>
          <td class="text1"><?php echo "$nom_vou"; ?></td>
          <td class="text1"><?php echo "$inf_vou"; ?></td>
          <td class="text1" align="center"><img src="Imagens/conquistas/<?php echo "$link_vou"; ?>.gif" /></td>
          <td class="text1">F$ <?php echo "$val_vou"; ?></td>
          <td class="text1" align="center"><a href="deletvoucher.php?id=<?=$ida_vou?>" style="text-decoration:none; color:#000;">X</a></td>
        </tr>
        <?php 
          } 
        ?>
      </table>
    </td>
    <td width="5%" rowspan="3">&nbsp;</td>
  </tr>
  <tr>
    <td height="24" class="text1">&nbsp;</td>
  </tr>
</table>
</td>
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