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
<?php
  include('restt.php');
  include('conectar.php');

  $nomei			 = $_POST['nomei'];
  $maili			 = $_POST['maili'];
  $enderecoi	 = $_POST['enderecoi'];
  $estadoi		 = $_POST['estadoi'];
  $paisi			 = $_POST['paisi'];
  $idadei			 = $_POST['idadei'];
  $enteri			 = $_POST['enteri'];
  $mailif			 = $maili."@bcm.ck";
  //---- maili iguais
  $query_maili = "SELECT * FROM usuarios WHERE intermail = ?";
  $stmt_maili  = $mysqli->prepare($query_maili);
  $stmt_maili->bind_param("s", $mailif);
  $stmt_maili->execute();
  $res_maili   = $stmt_maili->get_result();
  $nmaili      = $res_maili->num_rows;
  //---- Fim

  if($nmaili == 1){
?>
  <table align='center' background='Imagens/backpayed.png' width='681' height='452' border='0'>
    <tr>
      <td height='111'><h1 class='texto1'>&nbsp;</h1></td>
    </tr>
    <tr>
      <td height='136'>
        <span class='texto1'>
          <h1>Este email interno j&aacute; est&aacute; sendo utilizado!</h1>
        </span>
        <p class='texto1'>
          <a href='javascript: window.history.go(-1)'>Clique aqui para voltar</a>
        </p>
      </td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
  </table>
<?php
  }else{
    $query_update = "UPDATE usuarios SET nome = ?, intermail = ?, endereco = ?, estado = ?, pais = ?, idade = ?, enter = ? WHERE ncartao = ?";
    $stmt_update  = $mysqli->prepare($query_update);
    $stmt_update->bind_param(
      "sssssssi",
      $nomei, //=== Nome
      $mailif, //=== Intermail
      $enderecoi, //=== Endereço
      $estadoi, //=== Estado
      $paisi, //=== País
      $idadei, //=== Idade
      $enteri, //=== Conta configurada (1)
      $login_ncartaou //=== No Cartao
    );
    $stmt_update->execute();

    header("Location: cliente.php");
  }
?>