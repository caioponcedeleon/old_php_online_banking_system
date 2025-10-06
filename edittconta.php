<?php
include('restt.php');
include('conectar.php');

$enderecoi		 = $_POST['enderecoi'] ?? '';
$paisi			 = $_POST['paisi'] ?? '';
$idadei			 = $_POST['idadei'] ?? '';

$query_edit		 = "UPDATE usuarios SET endereco = ?, pais = ?, idade = ? WHERE ncartao = ?";
$stmt_edit		 = $mysqli->prepare($query_edit);
$stmt_edit->bind_param("sssi", $enderecoi, $paisi, $idadei, $login_ncartaou);
$stmt_edit->execute();

header("Location: editconta.php");
?>