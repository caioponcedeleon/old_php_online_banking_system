<title>Banki dof Cannes Mignoniis - Lhe d'argent dof lhe Cachdog</title>
<script language='JavaScript'>
function SomenteNumero(e){
    var tecla=(window.event)?event.keyCode:e.which;   
    if((tecla>47 && tecla<58)) return true;
    else{
    	if (tecla==8 || tecla==0) return true;
	else  return false;
    }
}
</script>
<link href="menu_assets/styles.css" rel="stylesheet" type="text/css">
<style type="text/css">
#estrangeiro,#nacional{background:transparent;border:0;color:#000;font-family:verdana;font-size:20px;text-align:right;width:5em}
</style>
</head>
<body background="Imagens/background.png" leftmargin="0" topmargin="0" rightmargin="0">
<table background="Imagens/background.png" width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="39%"><table width="193" border="0" cellpadding="0" cellspacing="0">
      <tr>
        <td width="16">&nbsp;</td>
        <td width="111"><img src="Imagens/FlupGovernLogo.png" alt="" width="111"></td>
        <td width="66"><strong class="text1">Banki dof<br>
          Cannes Mignoniis</strong></td>
      </tr>
    </table></td><td width="45%">&nbsp;</td>
    <td width="15%"><table width="200" border="0" class="borda" background="Imagens/tablas.png">
      <tr>
        <td><strong class="text1">Acessar conta</strong>
          <form name="form1" target="_blank" method="post" action="entrar.php">
            <table width="293" class="borda" border="0">
              <tr>
                <td width="114"><span class="text1">N&deg; do cartão:</span></td>
                <td width="85"><span class="text1">Senha:</span></td>
                <td width="57" rowspan="3" align="center"><span class="text1">
                  <input class="text1" style="height:50px; width:60px;" type="submit" name="button" id="button" value="Entrar">
                </span></td>
                <td width="9" rowspan="2" >&nbsp;</td>
              </tr>
              <tr>
                <td><label for="ncartao"></label>
                  <input name="ncartao" type="text" class="borda" id="ncartao" onKeyPress='return SomenteNumero(event)' maxlength="16"></td>
                <td><input name="senha" type="password" class="borda" id="senha" onKeyPress='return SomenteNumero(event)' size="10" maxlength="4"></td>
              </tr>
            </table>
          </form></td>
        </tr>
    </table>
      </td><td>&nbsp;&nbsp;</td>
  </tr>
</table>
<div id='cssmenu'>
  <ul>
   <li class='active'><a href='index.php'><span>Home</span></a></li>
   <li><a href='inscrever.php'><span>Inscrever-se</span></a></li>
   <li><a href='cotacao.php'><span>Cotação</span></a></li>
   <li><a href='oquee.php'><span>O que é?</span></a></li>
   <li class='last'><a href='jurisdicao.php'><span>Jurisdição</span></a></li>
</ul>
</div>