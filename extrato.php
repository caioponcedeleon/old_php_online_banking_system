<?php include('headclient.php'); ?>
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
            <h1>Extrato</h1>
            <h3>Aqui você pode ver quanto, quando* e com o que você gastou seus flupus!</h3>
          </td>
        </tr>
        <tr>
          <td width="5%" rowspan="3">&nbsp;</td>
          <td width="40%"><table width="100%" cellspacing="3" border="0">
          <tr bgcolor="#CCCCCC">
          <td class="text1" width="40%">Produto</td>
          <td class="text1" width="20%">Custo</td>
          <td class="text1" width="20%">Saldo após transação</td>
          <td class="text1" width="20%">Data e Hora da transação</td>
        </tr>
        <?php
          $query_ext= "SELECT * FROM registros WHERE ncartao = ?";
          $stmt_ext = $mysqli->prepare($query_ext);
          $stmt_ext->bind_param('i', $login_ncartaou);
          $stmt_ext->execute();
          $res_ext= $stmt_ext->get_result();

          while($extrato = $res_ext->fetch_array()){

            $msgext  = $extrato['mensagem'];
            $custext = $extrato['custo'];
            $saldext = $extrato['saldo'];
            $saldaext= $extrato['saldoantes'];
            $dataext = $extrato['data'];

        ?>
          <tr bgcolor="#999999">
            <td class="text1"><?php echo "$msgext"; ?></td>
            <td class="text1">F$ <?php if($saldext > $saldaext){ echo "+"; }else{ echo "-"; } ?><?php echo "$custext"; ?></td>
            <td class="text1">F$ <?php echo "$saldext"; ?></td>
            <td class="text1"><?php echo "$dataext"; ?></td>
            </tr>
        <?php 
          }
        ?>
      </table>
    </td>
    <td width="5%" rowspan="3">&nbsp;</td>
  </tr>
  <tr>
  <td height="24" class="text1">* (os extratos com mais de um ano são apagados!)</td>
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