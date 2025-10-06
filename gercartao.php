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
    <td colspan="4" class="text1"><h1>Gerar novo cartão</h1>
    <h3>Aqui você pode gerar um novo cartão!</h3></td>
  </tr>
  <tr>
    <td width="5%" rowspan="3">&nbsp;</td>
    <td width="40%">
      <form id="form1" name="form1" method="post" action="criarcartao.php">
        <table align="center" width="281" border="0">
          <tr>
            <td width="113" class="text1">N&deg; do cartão:</td>
            <td width="71">
              <label for="ncartaoum"></label>
              <?php
                $cartum = $_GET['cartum'] ?? '';
              ?>
              <input value="<?php if($cartum != ""){ echo "$cartum"; }else{ echo ""; } ?>" type="text" name="ncartaoum" id="ncartaoum" />
            </td>
          </tr>
          <tr>
            <td colspan="2" align="center"><input type="submit" name="Continuar" id="Continuar" value="Continuar" /></td>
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