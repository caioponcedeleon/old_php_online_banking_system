<?php

$mesval	    = $_POST['mesval'];
$anoval	    = $_POST['anoval'];
$ncartao    = $_POST['ncartaoum'];
$nome	    = $_POST['nome'];
$n1		    = $_POST['n1'];
$n2		    = $_POST['n2'];
$n3		    = $_POST['n3'];
$n4		    = $_POST['n4'];
$tipo	    = $_POST['tipo'];
?>
<style type="text/css">
@font-face {
    font-family: 'card';
    src: url('Imagens/card.ttf') format('truetype');
    font-weight: normal;
    font-style: normal;
	font-variant: normal;
}
.stylonormal {font-family: card, Helvetica, sans-serif; color:#cccbd3}
.styloplus {font-family: card, Helvetica, sans-serif; color:#5e5e5e}

    #printable { display: none; }

    @media print
    {
    	#non-printable { display: none; }
    	#printable { display: block; }
    }
    .noms {
	font-family: Verdana, Geneva, sans-serif;
}
</style>
    <div><div style="position: absolute; left: 167px; top: 80px; font-size: 20px;" class="stylo">
 <img src="barrad.php?text=<?=$ncartao; ?>" alt="123ABC" height="25"/>
</div>
<div style="position: absolute; left: 30px; top: 466px; font-size: 20px;" class="stylo<?=$tipo; ?>">
  <?php echo "$nome"; ?>
</div>
<div style="position: absolute; left: 30px; top: 373px; font-size: 30px; width: 420px; font-family:card;" class="stylo<?=$tipo; ?>">
<?php echo "$n1"; ?>-<?php echo "$n2"; ?>-<?php echo "$n3"; ?>-<?php echo "$n4"; ?></div>
<div style="position: absolute; left: 341px; top: 466px; font-size: 20px;" class="stylo<?=$tipo; ?>">
<?php echo "$mesval"; ?>/<?php echo "$anoval"; ?>
</div>
<div><img style="width:460; height:500;" src="Imagens/<?=$tipo; ?>.png" /></div>
<br />
<br />
<span class="noms"><a href="cliente.php" style="text-decoration: none; color: #000;">Voltar &agrave; p&aacute;gina do cliente</a></span> 