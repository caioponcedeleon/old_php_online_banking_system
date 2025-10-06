<?php
include('headclient.php'); 

if($adm != 1){
header("cliente.php");
exit();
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
              <h1>Listar contas</h1>
              <h3>Aqui você pode ver todas as contas cadastradas (as não usadas ainda aparecem primeiro)</h3>
            </td>
          </tr>
          <tr>
            <td width="5%" rowspan="3">&nbsp;</td>
            <td width="40%"><table width="100%" cellspacing="3" border="0">
            <tr bgcolor="#CCCCCC">
            <td class="text1">N&deg; da conta</td>
            <td class="text1">Nome</td>
            <td class="text1">Crédito</td>
            <td class="text1">Tipo</td>
            <td class="text1">Endereço</td>
            <td class="text1">Admin</td>
            <td class="text1">Ver senha</td>
            <td class="text1">Gerar cartão</td>
            <td class="text1">Deletar</td>
          </tr>
  <script language="JavaScript">
  function abrir(URL) {
    var width = 261;
    var height = 140;
    
    var left = 99;
    var top = 99;
    
    window.open(URL,'janela', 'width='+width+', height='+height+', top='+top+', left='+left+', scrollbars=yes, status=no, toolbar=no, location=no, directories=no, menubar=no, resizable=no, fullscreen=no'); 
  }
  </script>
  <?php
    $query_list = "SELECT * FROM usuarios ORDER BY enter";
    $stmt_list  = $mysqli->prepare($query_list);
    $stmt_list->execute();
    $res_list   = $stmt_list->get_result();
    
    while($listar = $res_list->fetch_array()){
    
      $id_conta   = $listar['id'];
      $nome_conta = $listar['nome'];
      $n_conta    = $listar['ncartao'];
      $cre_conta  = $listar['credito'];
      $tipo_conta = $listar['tipo'];
      $end_conta  = $listar['endereco'];
      $est_conta  = $listar['estado'];
      $pais_conta = $listar['pais'];
      $adm_conta  = $listar['adm'];

  ?>
      <tr bgcolor="#999999">
        <td class="text1"><?php echo "$n_conta"; ?></td>
        <td class="text1"><?php echo "$nome_conta"; ?></td>
        <td class="text1"><?php echo "$cre_conta"; ?></td>
        <td class="text1"><?php echo "$tipo_conta"; ?></td>
        <td class="text1"><?php echo "$end_conta"; ?>, <?=$est_conta; ?>, <?=$pais_conta; ?></td>
        <td class="text1"><?php echo "$adm_conta"; ?></td>
        <td class="text1"><a href="javascript:abrir('showsenha.php?id=<?=$id_conta;?>');" style="text-decoration:none; color:#000;">Senha</a></td>
        <td class="text1"><a href="gercartao.php?cartum=<?=$n_conta;?>" style="text-decoration:none; color:#000;">Gerar Cartão</a></td>
        <td class="text1" align="center">
          <script>
            function AlertIt<?=$id_conta;?>d() {
              var answer = confirm ("Você realmente quer deletar a conta <?=$n_conta; ?> de <?=$nome_conta; ?>?")
              if (answer)
              window.location="deletconta.php?id=<?=$id_conta;?>";
            }
          </script>
      <a href="javascript:AlertIt<?=$id_conta; ?>d();"" style="text-decoration:none; color:#000;">X</a></td>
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