<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<?php include('heades.php'); ?>
<table width="100%" height="100%" cellpadding="0" cellspacing="0" border="0">
  <tr>
    <td width="5%">&nbsp;</td>
    <td bgcolor="#FFFFFF" width="90%">&nbsp;</td>
    <td width="5%">&nbsp;</td>
  </tr>
  <tr>
    <td height="211">&nbsp;</td>
    <td bgcolor="#FFFFFF"><table width="100%" cellspacing="10" border="0">
      <tr>
        <td width="5%">&nbsp;</td>
        <td width="40%" rowspan="2"><table class="borda" width="100%" height="100%" background="Imagens/tablas.png" border="0">
          <tr>
            <td width="10">&nbsp;</td>
            <td width="149">&nbsp;</td>
            <td width="10">&nbsp;</td>
          </tr>
          <tr>
            <td height="135">&nbsp;</td>
            <td align="center"><table width="100%" border="0">
                <tr>
                  <td><img src="Imagens/cardsexem.png" /></td>
                  <td class="text1"><h2><a href="oquee.php" style="text-decoration:none; color:#000;">Inscreva-se para um cartão HOJE! Aqui!</a></h2></td>
                  </tr>
                <tr>
                  <td colspan="2" class="text1">Ganhe Flupus, Conquistas e muito mais! Sempre que você tiver uma nova conquista você pode ganhar Flupus, assim como também pode transferi-los para outras contas e adicioná-los à sua!</td>
                  </tr>
                  <tr><td colspan="2">&nbsp;</td>
              </table></td>
            <td>&nbsp;</td>
          </tr>
        </table></td>
        <td width="35%"><table align="right" background="Imagens/tablas.png" class="borda" width="148" border="0">
          <tr>
            <td width="54">&nbsp;</td>
            <td width="77"><strong><span class="text1">Conversor de moedas
              </span>
              </strong>
              <table width="308" border="0">
                <tr>
    <td width="137" align="center">&nbsp;</td>
    <td width="37" align="center" rowspan="3"><h1>=</h1></td>
    <td width="112" align="center" class="text1">&nbsp;</td>
  </tr>
  
  <tr>
    <td align="center" class="fx">
  <table align="center" width="200" border="0">
  <tr>
    <td align="center" class="text1">R$
      <input name="Amount" id="estrangeiro" value="1,00"
maxlength="15" size="15" autocomplete="off" class="borda2" style="width:2.3000000000000003em;" /></td>
    </tr><tr>
    <td align="center">&nbsp;</td>
    </tr>
</table>
    </td>
    
    <td align="center" class="fx">
        <table align="center" width="200" border="0">
  <tr>
    <td align="center" class="text1">F$
      <input id="nacional" value="71,94"
maxlength="15" size="15" autocomplete="off" class="borda2" /><script type="text/javascript">
/* <![CDATA[ */
elEst = elById('estrangeiro');
elNac = elById('nacional');
spans = elByTag('span');
isFocus = false;
MOEDA_ESTRANGEIRA = "real";

function elById(id) {
  return document.getElementById(id);
}

function elByTag(tag) {
  return document.getElementsByTagName(tag);
}

HashParams = (function() {
  var params, param, value;

  function reloadParams() {
    var actualParams = window.location.hash.match(/^#(.*)=(.*)$/);
    if (!actualParams) {
      param = "";
      value = ""
    }
    else if (actualParams != params) {
      params = actualParams;
      param = params[1];
      value = params[2];
    }
  }

  function setParam(param, value) {
    unsetOnHashChanged();
    window.location.replace("#" + param + "=" + value);
    setOnHashChanged();
  }

  function setOnHashChanged() {
    // para não disparar o hashchange depois do setParams
    // o hashchange estava sendo disparado depois da execução do setParam
    // não adiantava remover o event handler e depois colocá-lo de novo
    window.setTimeout(function() {
      if (window.addEventListener) {
        window.addEventListener('hashchange', calcularComParamDaHash, false);
      } else {
        window.attachEvent('onhashchange', calcularComParamDaHash, false);
      }
    }, 100);
  }

  function unsetOnHashChanged() {
    if (window.removeEventListener) {
      window.removeEventListener('hashchange', calcularComParamDaHash, false);
    } else {
      window.detachEvent('onhashchange', calcularComParamDaHash, false);
    }
  }

  function getParam() {
    reloadParams();
    return param;
  }

  function getValue() {
    reloadParams();
    return value;
  }

  return {
    getParam: getParam,
    getValue: getValue,
    setParam: setParam,
    setOnHashChanged: setOnHashChanged,
    unsetOnHashChanged: unsetOnHashChanged
  }
})();

function calculaCotacao(elDigitado, elDestino) {
  if (elDigitado.value.match(/[^0-9\,]/g)){
    elDigitado.value = elDigitado.value.replace(/[^0-9\,]/g, "");
  }

  txtDigitado = parseFloat(elDigitado.value.replace(',', '.'));

  if (isNaN(txtDigitado)) {
    elDestino.value = "0,00";
    return;
  }

  if (elDigitado == elNac) {
    elDestino.value = (txtDigitado / 71.94).toFixed(2);
  }
  else {
    elDestino.value = (txtDigitado * 71.94).toFixed(2);
  }

  elDestino.value = elDestino.value.replace('.',',');
}

function ativaQuadrado(){
  document.body.className = "activated";
}

function desativaQuadrado(){
  document.body.className = "";
}

function redimensionaCampo(el) {
  if (el.value.length < 3) {
    el.style.width = "2.2em";
  } else if (el.value.length > 10) {
    el.style.width = "6.7em";
  } else {
    el.style.width = (el.value.length * 0.65 - 0.3) + "em";
  }
}

function redimensionaCampos() {
  redimensionaCampo(elEst);
  redimensionaCampo(elNac);
}

function maximizaCampos() {
  elEst.style.width = elNac.style.width = 6.6+"em";
}

function minimizaCampos() {
  redimensionaCampos();
}

function consertaNumero(el) {
  if (!el.value.match(/\d/)) {
    el.value = "0,00";
  } else if (el.value.match(/^\d+(,\d*)?$/)) {
    // deixa somente 2 números depois da vírgula
    el.value = parseFloat(el.value.replace(',', '.')).toFixed(2).replace('.', ',');
  }
}

function calcularComParamDaHash() {
  var param = HashParams.getParam(), value = HashParams.getValue();

  if (!value.match(/^\d+(,\d*)?$/)) {
    return;
  }

  if (param == "flupus") {
    elNac.value = value;
    consertaNumero(elNac);
    calculaCotacao(elNac, elEst);
    HashParams.setParam("flupus", elNac.value);

    // senão ele foca no último elemento editado (a outra moeda) e dispara o cálculo novamente e erroneamente
    elNac.focus();
  } else if (param == MOEDA_ESTRANGEIRA) {
    elEst.value = value;
    consertaNumero(elEst);
    calculaCotacao(elEst, elNac);
    HashParams.setParam(MOEDA_ESTRANGEIRA, elEst.value);
    elEst.focus();
  }
}

calcularComParamDaHash();

redimensionaCampos();

HashParams.setOnHashChanged();

elEst.onkeyup = function(event) {
  if (!event) { event = window.event; }
  if (event.keyCode != 9) { calculaCotacao(this, elNac); } // se não for tab
  HashParams.setParam(MOEDA_ESTRANGEIRA, parseFloat(this.value.replace(',', '.')).toFixed(2).replace('.', ','));
};

elNac.onkeyup = function(event) {
  if (!event) { event = window.event; }
  if (event.keyCode != 9) { calculaCotacao(this, elEst); }
  HashParams.setParam("flupus", parseFloat(this.value.replace(',', '.')).toFixed(2).replace('.', ','));
};

elEst.onfocus = elNac.onfocus = function() {
  maximizaCampos();
  ativaQuadrado();
  isFocus = true;
};

elEst.onblur = elNac.onblur = function() {
  consertaNumero(this);
  minimizaCampos();
  desativaQuadrado();
  isFocus = false;
};

spans[0].onmouseover = spans[1].onmouseover = function() {
  if (!isFocus) {
    ativaQuadrado();
  }
};

spans[0].onmouseout = spans[1].onmouseout = function() {
  if (!isFocus) {
    desativaQuadrado();
  }
};
</script></td>
    </tr><tr>
    <td align="center">&nbsp;</td>
    </tr>
</table>
    </td>
  </tr>
</table></td>
            <td width="10">&nbsp;</td>
          </tr>
        </table></td><td width="10%" rowspan="3">&nbsp;</td>
      </tr>
      <tr>
        
        <td height="24">&nbsp;</td>
        <td><table align="center" background="Imagens/tablas.png" class="borda" width="450" border="0"><tr>
            <td>&nbsp;</td>
            <td class="text1">&nbsp;</td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td width="39">&nbsp;</td>
            <td width="359" class="text1"><strong>Jurisdição de Cannes Mignoniis</strong></td>
            <td width="38">&nbsp;</td>
          </tr> <tr>
            <td height="62">&nbsp;</td>
            <td class="text1"><a href="jurisdicao.php" style="text-decoration:none; color:#000;">Conheça até onde valem as regras de Cannes Mignoniis</a><br /><p align="center"><a href="jurisdicao.php" style="border:none;"><img src="Imagens/Cannes Mignoniis - divs.png" width="327" /></a></p></td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
          </tr>
        </table></td>
      </tr>
      <tr>
       <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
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
</body>
</html>