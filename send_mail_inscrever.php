<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Pagamento</title>

<style type="text/css">
.texto1 {
	font-family: Verdana, Geneva, sans-serif;
	text-align: center;
}
.texto1 strong {
	font-family: Verdana, Geneva, sans-serif;
	text-align: center;
}
.texto1 a {
	text-align: center;
}
</style>
</head>
<body>
<?php 
$dataHora	 = date("d/m/Y H:i:s");

if (isset($_POST["email"])) { 
  $ToEmail      = 'caioponcedeleon@gmail.com'; 
  $EmailSubject = 'Inscrição no BCM - Criar nova Conta'; 
  $mailheader   = "Email: ".$_POST["email"]."\r\n"; 
  $mailheader  .= "Enviada em: ".$dataHora."\r\n"; 
  $MESSAGE_BODY = "Nome: ".$_POST["name"]."\r\n"; 
  $MESSAGE_BODY.= "Conhece o 1002? - ".$_POST["pregunta"]."\r\n"; 
  mail($ToEmail, $EmailSubject, $MESSAGE_BODY, $mailheader) or die ("Failure"); 
?> 
<table align='center' background='Imagens/backpayed.png' width='681' height='452' border='0'>
  <tr>
<td height='111'><h1 class='texto1'>&nbsp;</h1></td>
  </tr>
  <tr>
<td height='136'><span class='texto1'>
<h1>Sua mensagem foi enviada!</h1>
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
<td height='111'><h1 class='texto1'>Inscreva-se!</h1></td>
  </tr>
  <tr>
<td height='136'><span class='texto1'>
</span>
  <form action="send_mail_inscrever.php" method="post">
<table align="center" width="513" border="0" cellspacing="2" cellpadding="0">
<tr>
<td width="51%" class="texto1">Seu nome:</td>
<td width="49%"><input name="name" type="text" id="name" required="required" size="32"></td>
</tr>
<tr>
<td class="texto1">Email válido:</td>
<td><input required="required" name="email" type="text" id="email" size="32"></td>
</tr>
<tr>
<td class="texto1">Já conheceu o 1002?</td>
<td align="left" class="texto1"><p>
  <label for="select"></label>
  <select name="pregunta" id="pregunta">
<option value="Não escolheu nada">Escolha uma alternativa</option>
<option value="Sim">Sim</option>
<option value="Não">Não</option>
  </select>
  <br />
</p></td>
</tr>
<tr>
<td class="bodytext" colspan="2" align="center"><input type="submit" name="Submit" value="Enviar"></td>
</tr>
</table>
</form> </p>
</td>
  </tr>
  <tr>
<td>&nbsp;</td>
  </tr>
</table>
<?php 
}; 
?>