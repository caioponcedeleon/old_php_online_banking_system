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
      <h1>Criar voucher</h1>
      <h3>Aqui você pode criar um novo voucher de conquista!</h3>
    </td>
  </tr>
  <tr>
    <td width="5%" rowspan="3">&nbsp;</td>
    <td width="40%"><form action="registvoucher.php" method="post"><table background="Imagens/tablas.png" class="borda" width="100%" border="0">
    <tr>
    <td width="6%">&nbsp;</td>
    <td width="88%">&nbsp;</td>
    <td width="6%">&nbsp;</td>
  </tr>
  <tr>
    <td height="87">&nbsp;</td>
    <td class="text1"><table width="100%" border="0"><tr><td width="25%">&nbsp;</td>
    <td width="25%" align="center">Código:</td>
    <td width="25%">
      <?php 
        $CaracteresAceitos = 'abcdxywzABCDZYWZ0123456789';
        $max    = strlen($CaracteresAceitos)-1;
        $codigo = null;
        for($i=0; $i < 5; $i++) {
          $codigo .= $CaracteresAceitos[mt_rand(0, $max)]; 
        }
      ?>
      <input name="codigoo" type="text" id="codigoo" onKeyPress='return SomenteNumero(event)' value="<?=$codigo; ?>" maxlength="4" /></td><td width="25%">&nbsp;
    </td>
  </tr>
  <tr>
    <td width="25%">&nbsp;</td>
    <td width="25%" align="center">Tipo:</td>
    <td width="25%"><label for="tipoo"></label>
      <select name="tipoo" class="tech" style="width:400px;" id="tech">
        <?php
          $query_conqlo = "SELECT * FROM conquistas";
          $stmt_conqlo  = $mysqli->prepare($query_conqlo);
          $stmt_conqlo->execute();
          $res_conqlo   = $stmt_conqlo->get_result();

          while($conquistlo = $res_conqlo->fetch_array()){

            $id_conq   = $conquistlo['id_conq'];
            $nome_conq = $conquistlo['nome'];
            $link_conq = $conquistlo['link'];
            $vale_conq = $conquistlo['vale'];
        ?>
          <option data-image="Imagens/conquistas/<?php echo "$link_conq"; ?>.gif" value="<?php echo "$id_conq"; ?>"><?php echo "$nome_conq"; ?> - F$ <?php echo "$vale_conq"; ?></option><?php } ?>
      </select>
    </td>
    <td width="25%">&nbsp;</td>
  </tr>
  <tr>
    <td width="25%" height="45">&nbsp;</td>
    <td width="25%" align="center">&nbsp;</td>
    <td width="25%">&nbsp;</td><td width="25%">&nbsp;</td>
  </tr>
  <tr>
    <td colspan="4" align="center"><input type="submit" name="button" id="button" value="Criar Voucher" /></td>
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
});
</script>
</body>
</html>