<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Conquista adicionada</title>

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
include('conectar.php');
include('restt.php');

$nomea			 = $_POST['nomea'];
$infoa			 = $_POST['infoa'];
$linka			 = $_POST['linka'];
$valea			 = $_POST['valea'];

//---- Infos conquista
$query_conqlo = "SELECT * FROM conquistas WHERE link = ?";
$stmt_conqlo  = $mysqli->prepare($query_conqlo);
$stmt_conqlo->bind_param("s", $linka);
$stmt_conqlo->execute();
$res_conqlo   = $stmt_conqlo->get_result();
$nconqlo	    = $res_conqlo->num_rows;

if($nconqlo == 1){
echo "<table align='center' background='Imagens/backpayed.png' width='681' height='452' border='0'>
<tr>
<td height='111'><h1 class='texto1'>&nbsp;</h1></td>
</tr>
<tr>
<td height='136'><span class='texto1'>
<h1>Este link já foi utilizado!</h1>
</span>
<p class='texto1'>  <a href='javascript: window.history.go(-1).php'>Clique aqui para voltar</a>
</p>
</td>
</tr>
<tr>
<td>&nbsp;</td>
</tr>
</table>";
}else{
//---- UPLOAD
if(isset($_FILES['file']['name']) && $_FILES['file']['name']!=='') {
    $ext = substr($_FILES['file']['name'], strpos($_FILES['file']['name'],'.'), strlen($_FILES['file']['name'])-1);     
    $imageName = time().$ext;
    $normalDestination = "Imagens/conquistas/" . $linka . ".gif";
    move_uploaded_file($_FILES['file']['tmp_name'], $normalDestination);
}
//---- FIM UPLOAD

$query_insert = "INSERT INTO conquistas (nome, info, link, vale) VALUES (?, ?, ?, ?)";
$stmt_insert  = $mysqli->prepare($query_insert);
$stmt_insert->bind_param("sssi",
  $nomea,
  $infoa,
  $linka,
  $valea
);
$stmt_insert->execute();
?><table align="center" background="Imagens/backpayed.png" width="681 " height="452" border="0">
<tr>
<td height="111"><h1 class="texto1"><strong>Conquista criada com sucesso!</strong></h1></td>
</tr>
<tr>
<td height="205" align="center"><table width="281" border="0">
<tr>
<td width="107" class="texto1">Nova conquista:</td>
<td width="115" class="texto1"><img src="Imagens/conquistas/<?php echo "$linka"; ?>.gif" title="<?php echo "$info_conq"; ?>" /></td>
</tr>
</table></td>
</tr>
<tr>
<td class="texto1"><a href="cliente.php">Clique aqui para voltar à página do cliente</a></td>
</tr>
</table>
<p class="texto1"><br />
<br>
</p>
<?php
}
?>
</body>
</html>