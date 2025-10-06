<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Registro de conta</title>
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

  $nu1			  = $_POST['n1'];
  $nu2			  = $_POST['n2'];
  $nu3			  = $_POST['n3'];
  $nu4			  = $_POST['n4'];
  $tipoo		  = $_POST['tipoo'];
  $senhao		  = $_POST['senhao'];
  $admi			  = $_POST['admi'];
  $ncartaonovo= "$nu1$nu2$nu3$nu4";

  //---- Infos conquista
  $query_conqlo = "SELECT * FROM usuarios WHERE ncartao = ?";
  $stmt_conqlo  = $mysqli->prepare($query_conqlo);
  $stmt_conqlo->bind_param('i', $ncartaonovo);
  $stmt_conqlo->execute();
  $res_conqlo   = $stmt_conqlo->get_result();
  $numa         = $res_conqlo->num_rows;

  if($numa == 1){
    echo "
      <table align='center' background='Imagens/backpayed.png' width='681' height='452' border='0'>
        <tr>
          <td height='111'><h1 class='texto1'>&nbsp;</h1></td>
        </tr>
        <tr>
          <td height='136'>
            <span class='texto1'>
              <h1>Já existe uma conta com este número!</h1>
            </span>
            <p class='texto1'><a href='criarconta.php'>Clique aqui para voltar</a></p>
          </td>
        </tr>
        <tr>
          <td>&nbsp;</td>
        </tr>
      </table>
    ";
  }else{

  $vazio        = '';
  $nullo        = 0;
  $credito_ini  = 100;

  $query_insert = "INSERT INTO usuarios (ncartao, senha, enter, nome, intermail, n1, n2, n3, n4, tipo, credito, endereco, estado, pais, idade, adm) VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
  $stmt_insert  = $mysqli->prepare($query_insert);
  $stmt_insert->bind_param("iiissiiiiiissssi",
    $ncartaonovo, //=== No Cartao
    $senhao, //=== Senha
    $nullo, //=== Nunca entrou (usuário novo)
    $vazio, //=== Nome do usuário
    $vazio, //=== Intermail
    $nu1, //=== Milhar 1
    $nu2, //=== Milhar 2
    $nu3, //=== Milhar 3
    $nu4, //=== Milhar 4
    $tipoo, //=== Tipo de cartão
    $credito_ini, //=== Crédito inicial (F$ 100)
    $vazio, //=== Endereço
    $vazio, //=== Estado
    $vazio, //=== País
    $vazio, //=== Data de criação
    $admi //=== Admin/usuário normal
  );
  $stmt_insert->execute();
?>
  <table align="center" background="Imagens/backpayed.png" width="681 " height="452" border="0">
    <tr>
      <td height="111"><h1 class="texto1"><strong>Conta criada com sucesso!</strong></h1></td>
    </tr>
    <tr>
      <td height="205" align="center">
        <table width="281" border="0">
          <tr>
            <td width="107" class="texto1">Número da nova conta:</td>
            <td width="115" class="texto1"><?=$ncartaonovo;?></td>
          </tr>
          <tr>
            <td class="texto1">Tipo:</td>
            <td class="texto1"><?=$tipoo;?></td>
          </tr>
        </table>
      </td>
    </tr>
    <tr>
      <td class="texto1">
        <a href="cliente.php">Clique aqui para voltar à página do cliente</a>
      </td>
    </tr>
  </table>
  <p class="texto1">
    <br />
    <br>
  </p>
<?php
  }
?>
</body>
</html>