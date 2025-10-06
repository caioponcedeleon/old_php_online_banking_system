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
            <td colspan="4" class="text1">
              <h1>Adicionar conquista</h1>
              <h3>Aqui você pode adicionar uma nova conquista e assim ganhar flupus!</h3>
            </td>
          </tr>
          <tr>
            <td width="5%" rowspan="3">&nbsp;</td>
            <td width="40%">
              <form action="registconquista.php" method="post">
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
                          <td width="25%" align="center">Código:</td>
                          <td width="25%">
                            <input name="codigoo" type="text" id="codigoo" onKeyPress='return SomenteNumero(event)' maxlength="5" />
                          </td>
                          <td width="25%">&nbsp;</td>
                        </tr>
                        <tr>
                          <td colspan="4" align="center"><input type="submit" name="button" id="button" value="Adicionar conquista" /></td>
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

  var pagename = document.location.pathname.toString();
  pagename = pagename.split("/");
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
//
</script>
</body>
</html>