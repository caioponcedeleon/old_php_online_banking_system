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
        <td colspan="4" class="text1"><h1>Nova mensagem</h1>
          <h3>Aqui você pode escrever uma nova mengasem!</h3></td>
             </tr>
      <tr>
        <td width="5%" rowspan="3">&nbsp;</td>
        <td width="40%"><script src="js/nicEdit-latest.js" type="text/javascript">
 
</script><br />
<script type="text/javascript">
bkLib.onDomLoaded(function() { new
nicEditor({buttonList : ['fontSize','fontFamily','fontFormat', 'bold', 'italic', 'underline', 'strikeThrough', 'subscript', 'superscript', 'html', 'image', 'link', 'unlink','forecolor','bgcolor']}).panelInstance('mensagfri'); });
</script>
<script languaje="javascript">
function Ok()
{
nicEditors.findEditor('mensagfri').saveContent();
document.formname.submit();
}
</script>
<form id="form1" name="form1" method="post" action="registmensagem.php"><table width="200" border="0">
          <tr>
            <td width="57" class="text1"><input name="myemaili" type="hidden" id="myemaili" value="<?=$emaili; ?>" />
              Emaili:</td>
            <td width="127">
              <label for="emailifri"></label>
              <input type="text" name="emailifri" id="emailifri" />
            </td>
            </tr>
          <tr>
            <td class="text1">Assunto:</td>
            <td><input type="text" name="assuntofri" id="assuntofri" /></td>
            </tr>
          <tr>
            <td class="text1">Mensagem:</td>
            <td>
<textarea cols="60" id="mensagfri" name="mensagfri" rows="12">
</textarea></td>
            </tr> <tr>
            <td class="text1" colspan="2" align="center"><input name="Envoyer" type="submit" value="Enviar" onClick="Ok();" /></td>
           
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