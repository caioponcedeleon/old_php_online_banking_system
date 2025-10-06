<?php include('headclient.php');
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
<td colspan="4" class="text1"><h1>Criar conquista</h1>
<h3>Aqui você pode criar uma nova conquista!</h3></td>
</tr>
<tr>
<td width="5%" rowspan="3">&nbsp;</td>
<td width="40%"><form action="registconquistanova.php" method="post" enctype="multipart/form-data"><table background="Imagens/tablas.png" class="borda" width="100%" border="0">
<tr>
<td width="6%">&nbsp;</td>
<td width="88%">&nbsp;</td>
<td width="6%">&nbsp;</td>
</tr>
<tr>
<td height="87">&nbsp;</td>
<td class="text1"><table width="100%" border="0"><tr><td width="25%">&nbsp;</td>
<td width="25%" align="center">Nome:</td>
<td width="25%"><input name="nomea" type="text" id="nomea" /></td><td width="25%">&nbsp;</td>
</tr>
<tr><td width="25%">&nbsp;</td>
<td width="25%" align="center">Info:</td>
<td width="25%"><label for="tipoo"></label>
<input name="infoa" type="text" id="infoa" /></td><td width="25%">&nbsp;</td>
</tr><tr><td width="25%">&nbsp;</td>
<td width="25%" align="center">Link:</td>
<td width="25%"><label for="tipoo"></label>
<input type="file" name="file" id="file" /></td><td width="25%">&nbsp;</td>
</tr><tr><td width="25%">&nbsp;</td>
<td width="25%" align="center">Link nome:</td>
<td width="25%"><label for="tipoo"></label>
<label for="file"></label>
<input type="text" name="linka" id="linka" /></td><td width="25%">&nbsp;</td>
</tr><tr><td width="25%">&nbsp;</td>
<td width="25%" align="center">Vale:</td>
<td width="25%"><label for="tipoo"></label>
<input name="valea" type="text" id="valea" onkeypress='return SomenteNumero(event)' /></td><td width="25%">&nbsp;</td>
</tr>
<tr>
<td colspan="4" align="center"><input type="submit" name="button" id="button" value="Criar Conquista" /></td>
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
//console.log(e);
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