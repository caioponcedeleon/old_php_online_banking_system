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
            <h1>Requerir um novo cartão</h1>
            <h3>Você pode aqui requerir um cartão caso seu cartão tenha se perdido ou sido extraviado!</h3>
          </td>
        </tr>
        <tr>
          <td width="5%" rowspan="3">&nbsp;</td>
          <td width="40%" height="78">
            <?php 
            $dataHora = date("d/m/Y H:i:s");
            if (isset($_POST["email"])) { 
              $ToEmail      = 'caioponcedeleon@gmail.com'; 
              $EmailSubject = 'Requerimento de um novo cartão'; 
              $mailheader   = "Email: ".$_POST["email"]."\r\n"; 
              $mailheader  .= "Enviada em: ".$dataHora."\r\n"; 
              $MESSAGE_BODY = "Número do cartão: ".$login_ncartaou."";
              $MESSAGE_BODY = "Nome do cartão: ".$_POST["nomecartao"]."\r\n"; 
              $MESSAGE_BODY.= "Creditos da conta - ".$_POST["creditoscartao"]."\r\n"; 
              $MESSAGE_BODY.= "Idade da conta - ".$_POST["idadecartao"]."\r\n"; 
              $MESSAGE_BODY.= "Quantas conquistas tem a conta - ".$_POST["conquistascartao"]."\r\n"; 
              mail($ToEmail, $EmailSubject, $MESSAGE_BODY, $mailheader) or die ("Failure"); 
              ?> 
              <table align='center' background='Imagens/backpayed.png' width='681' height='452' border='0'>
                <tr>
                  <td height='111'><h1 class='texto1'>&nbsp;</h1></td>
                </tr>
                <tr>
                  <td height='136' align="center">
                    <span class='text1'>
                      <h1>Seu requerimento foi enviado!</h1>
                    </span>
                    <p class='texto1'>&nbsp;</p>
                  </td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                </tr>
              </table>
              <?php 
            } else { 
            ?> 
            <table align='center' background='Imagens/backpayed.png' width='681' height='452' border='0'>
              <tr>
                <td height='111' align="center"><h1 class='text1'>Requerir um cartão plus</h1></td>
              </tr>
              <tr>
              <td height='136'>
                <span class='texto1'></span>
                <form action="send_mail_inscrever.php" method="post">
                  <table align="center" width="513" border="0" cellspacing="2" cellpadding="0">
                    <tr>
                      <td width="51%" class="text1">N&deg; do seu cartão:</td>
                      <td width="49%"><?php echo "$nu1-$nu2-$nu3-$nu4"; ?>
                        <input name="ncartao" type="hidden" id="ncartao" value="<?php echo "$login_ncartaou"; ?>" />
                      </td>
                    </tr>
                    <tr>
                      <td class="text1">Nome do cartão:</td>
                      <td><input required name="nomecartao" type="text" id="email" value="<?php echo "$nome"; ?>" size="32"></td>
                    </tr>
                    <tr>
                      <td class="text1">Email válido:</td>
                      <td><input required name="email" type="text" id="email" size="32"></td>
                    </tr>
                    <tr>
                      <td class="bodytext" colspan="2" align="center">
                        <input name="creditoscartao" type="hidden" id="creditoscartao" value="<?php echo "$credit"; ?>" />
                        <input name="idadecartao" type="hidden" id="idadecartao" value="<?php echo "$idade"; ?>" />
                        <input name="conquistascartao" type="hidden" id="conquistascartao" value="<?php echo "$nconquistas"; ?>" />
                        <input type="submit" name="Submit" value="Enviar">
                      </td>
                    </tr>
                  </table>
                </form>
              </p>
          </td>
        </tr>
        <tr>
          <td>&nbsp;</td>
        </tr>
      </table>
      <?php 
      }
      ?>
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