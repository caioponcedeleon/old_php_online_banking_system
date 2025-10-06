
<script src="nicEdit-latest.js" type="text/javascript">
 
</script><br />
<script type="text/javascript">
bkLib.onDomLoaded(function() { new
nicEditor({buttonList : ['fontSize','fontFamily','fontFormat', 'bold', 'italic', 'underline', 'strikeThrough', 'subscript', 'superscript', 'html', 'image', 'link', 'unlink','forecolor','bgcolor','xhtml']}).panelInstance('texinicial'); });
</script>
<script languaje="javascript">
function Ok()
{
nicEditors.findEditor('textarea1').saveContent();
document.formname.submit();
}
</script>
<br />
<form action="testu.php" method="get">
<textarea cols="60" id="texinicial" name="texinicial" rows="12">Hola, Esta es una prueba (puede tardar unos segundos)</textarea><br />
<input name="Envoyer" type="submit" onClick = "Ok();" value="Enviar" /></form>