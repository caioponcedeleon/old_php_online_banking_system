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
                <td colspan="4" class="text1"><h1>Criar conta</h1>
                <h3>Aqui você pode criar um nova conta!</h3></td>
              </tr>
              <tr>
                <td width="5%" rowspan="3">&nbsp;</td>
                <td width="40%">
                  <form action="registconta.php" method="post">
                    <table background="Imagens/tablas.png" class="borda" width="100%" border="0">
                      <tr>
                        <td width="6%">&nbsp;</td>
                        <td width="88%">&nbsp;</td>
                        <td width="6%">&nbsp;</td>
                      </tr>
                      <tr>
                        <td height="87">&nbsp;</td>
                        <td class="text1">
                          <table width="100%" border="0">
                            <tr>
                              <td width="25%">&nbsp;</td>
                              <td width="25%" align="center"><label for="n1">N&deg; do cartão:</label></td>
                              <td width="25%">
                                <?php 
                                  $CaracteresAceitos = '123456789';
                                  $max               = strlen($CaracteresAceitos) - 1;

                                  $senhao  = ''; 
                                  $ncarto1 = ''; 
                                  $ncarto2 = ''; 
                                  $ncarto3 = ''; 
                                  $ncarto4 = '';
                                  for ($i = 0; $i < 4; $i++) {
                                      $senhao .= $CaracteresAceitos[mt_rand(0, $max)];
                                      $ncarto1 .= $CaracteresAceitos[mt_rand(0, $max)];
                                      $ncarto2 .= $CaracteresAceitos[mt_rand(0, $max)];
                                      $ncarto3 .= $CaracteresAceitos[mt_rand(0, $max)];
                                      $ncarto4 .= $CaracteresAceitos[mt_rand(0, $max)];
                                  }
                                ?>
                                <table width="200" border="0">
                                  <tr>
                                    <td><input name="n1" type="text" id="n1" value="<?=$ncarto1; ?>" size="8" maxlength="4"></td>
                                    <td align="center">-</td>
                                    <td><input name="n2" type="text" id="n2" value="<?=$ncarto2; ?>" size="8" maxlength="4"></td>
                                    <td align="center">-</td>
                                    <td><input name="n3" type="text" id="n3" value="<?=$ncarto3; ?>" size="8" maxlength="4"></td>
                                    <td align="center">-</td>
                                    <td><input name="n4" type="text" id="n4" value="<?=$ncarto4; ?>" size="8" maxlength="4"></td>
                                  </tr>
                                </table>
                              </td>
                              <td width="25%">&nbsp;</td>
                            </tr>
                            <tr>
                              <td width="25%">&nbsp;</td>
                              <td width="25%" align="center"><label for="tipoo">Tipo:</label></td>
                              <td width="25%">
                                <select name="tipoo" class="tech" style="width:400px;" id="tipoo">
                                  <option data-image="Imagens/normalicon.png" data-description="Cartão normal" value="normal">Flup Card</option>
                                  <option data-image="Imagens/plusicon.png" data-description="Cartão plus" value="plus">Flup Card +</option>
                                </select>
                              </td>
                              <td width="25%">&nbsp;</td>
                            </tr>
                            <tr>
                              <td width="25%">&nbsp;</td>
                              <td width="25%" align="center"><label for="senhao">Senha:</label></td>
                              <td width="25%">
                                <input name="senhao" type="text" id="senhao" value="<?=$senhao; ?>" size="8" maxlength="4">
                              </td>
                              <td width="25%">&nbsp;</td>
                            </tr>
                            <tr>
                              <td width="25%" height="45">&nbsp;</td>
                              <td width="25%" align="center"><label for="admin">Admin:</label></td>
                              <td width="25%">
                                <select name="admi" class="tech" style="width:400px;">
                                  <option data-description="Não é administrador" value="0" selected>Usuário Normal</option>
                                  <option data-description="É administrador, pode criar vouchers de conquista, adicionar créditos em contas, criar contas, etc." value="1">Administrador</option>
                                </select>
                              </td>
                              <td width="25%">&nbsp;</td>
                            </tr>
                            <tr>
                              <td colspan="4" align="center"><input type="submit" name="button" id="button" value="Criar Conta" /></td>
                            </tr>
                          </table>
                        </td>
                        <td>&nbsp;</td>
                      </tr>
                      <tr>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                      </tr>
                    </table>
                  </form>
                </td>
                <td width="5%" rowspan="3">&nbsp;</td>
              </tr>
              <tr>
                <td height="24">&nbsp;</td>
              </tr> 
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
<script>
$(document).ready(function(e) {
  //no use
  try {
    var pages = $("#pages").msDropdown({on:{change:function(data, ui) {
      var val = data.value;
      if(val!="")
      window.location = val;
    }}}).data("dd");

    var pagename  = document.location.pathname.toString();
    pagename      = pagename.split("/");
    pages.setIndexByValue(pagename[pagename.length-1]);
    $("#ver").html(msBeautify.version.msDropdown);
  } catch(e) {
    console.log(e);
  }

  $("#ver").html(msBeautify.version.msDropdown);

  //convert
  $("select").msDropdown({roundedBorder:false});
  createByJson();
  $("#tech").data("dd");
});

function showValue(h) {
  console.log(h.name, h.value);
}
$("#tech").change(function() {
  console.log("by jquery: ", this.value);
})
</script>
</body>
</html>