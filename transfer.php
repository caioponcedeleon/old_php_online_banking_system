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
        <td colspan="4" class="text1"><h1>Transferência</h1>
          <h3>Aqui você pode transferir flupus para outros cartões!</h3></td>
             </tr>
      <tr>
        <td width="5%" rowspan="3">&nbsp;</td>
        <td width="40%"><form action="transferir.php" method="post"><table background="Imagens/tablas.png" class="borda" width="100%" border="0">
          <tr>
            <td width="6%">&nbsp;</td>
            <td width="88%">&nbsp;</td>
            <td width="6%">&nbsp;</td>
          </tr>
          <tr>
            <td height="87">&nbsp;</td>
            <td class="text1"><table width="100%" border="0">
              <tr><td width="25%">&nbsp;</td>
                <td width="25%%" align="center"><strong>N&deg; do cartão</strong> que irá receber o crédito:</td>
                <td width="25%%">
                  <label for="ncartaopro"></label>
                  <input name="ncartaopro" type="text" id="ncartaopro" maxlength="16" onKeyPress='return SomenteNumero(event)' />
                </td><td width="25%">&nbsp;</td>
                </tr>
              <tr><td width="25%">&nbsp;</td>
                <td width="25%%" align="center">Quantia a ser transferida:</td>
                <td width="25%%"><input name="quantia" type="text" id="quantia" onKeyPress='return SomenteNumero(event)' maxlength="16" /></td>
                <td width="25%">(Você possui F$ <?php echo "$credit"; ?>)</td>
                </tr><tr><td width="25%">&nbsp;</td>
                <td width="25%%" align="center">Sua senha:</td>
                <td width="25%%"><input name="tamo" type="password" id="tamo" onKeyPress='return SomenteNumero(event)' size="8" maxlength="4" /></td><td width="25%">&nbsp;</td>
                </tr>
              <tr>
                <td colspan="4" align="center"><input type="submit" name="button" id="button" value="Transferir" /></td>
                </tr>
            </table></td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
          </tr>
        </table></form></td>
        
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