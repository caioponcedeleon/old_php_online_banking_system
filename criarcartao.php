<?php include('headclient.php'); ?>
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
          <td colspan="4" class="text1">
            <h1>Gerar novo cartão</h1>
            <h3>Aqui você pode gerar um novo cartão!</h3>
          </td>
        </tr>
        <tr>
          <td width="5%" rowspan="3">&nbsp;</td>
          <td width="40%">
            <form id="form1" class="textos" name="form1" method="post" action="barcode.php">
            <?php
              $ncartaoum		 = $_POST['ncartaoum'];
                
              //---- Infos cartao a ser gerado
              $query_card = "SELECT * FROM usuarios WHERE ncartao = ?";
              $stmt_card  = $mysqli->prepare($query_card);
              $stmt_card->bind_param("i", $ncartaoum);
              $stmt_card->execute();
              $res_card   = $stmt_card->get_result();

              $infocard = $res_card->fetch_array();

              $num1	  = $infocard['n1'];
              $num2	  = $infocard['n2'];
              $num3	  = $infocard['n3'];
              $num4	  = $infocard['n4'];
              $tipom	= $infocard['tipo'];

            ?>
              <table width="302" align="center" border="0">
                <tr>
                  <td width="292" class="text1">Tipo:</td>
                </tr>
                <tr>
                  <td>
                    <label for="tipo"></label>
                      <select name="tipo" id="tipo">
                      <option value="<?=$tipom;?>"><?=$tipom;?></option>
                      <option disabled="disabled">Escolha um</option>
                      <option value="normal">Normal</option>
                      <option value="plus">Plus</option>
                    </select>
                  </td>
                </tr>
                <tr>
                  <td class="text1">N&deg; Cartão:</td>
                </tr>
                <tr>
                  <td>
                    <label for="n1"></label>
                    <input name="ncartaoum" type="text" id="ncartaoum" value="<?=$ncartaoum; ?>" />
                    <br />
                  </td>
                </tr>
                <tr>
                  <td>
                    <label for="n1"></label><input name="n1" type="text" id="n1" value="<?=$num1; ?>" size="5" maxlength="4" />
                    -
                    <input name="n2" type="text" id="n2" value="<?=$num2; ?>" size="5" maxlength="4" />
                    -
                    <input name="n3" type="text" id="n3" value="<?=$num3; ?>" size="5" maxlength="4" />
                    -
                    <input name="n4" type="text" id="n4" value="<?=$num4; ?>" size="5" maxlength="4" />
                  </td>
                </tr>
                <tr>
                  <td class="text1">Válidade:</td>
                </tr>
                <tr>
                  <td>
                    <label for="mesval"></label>
                    <select name="mesval" id="mesval">
                      <option value="JAN" selected="selected">JAN</option>
                      <option value="FEV">FEV</option>
                      <option value="MAR">MAR</option>
                      <option value="ABR">ABR</option>
                      <option value="MAIO">MAIO</option>
                      <option value="JUN">JUN</option>
                      <option value="JUL">JUL</option>
                      <option value="AGO">AGO</option>
                      <option value="SET">SET</option>
                      <option value="OUT">OUT</option>
                      <option value="NOV">NOV</option>
                      <option value="DEZ">DEZ</option>
                    </select>
                      /
                    <label for="anoval"></label>
                    <select name="anoval" id="anoval">
                      <option value="2014">2014</option>
                      <option value="2015">2015</option>
                      <option value="2016">2016</option>
                      <option value="2017">2017</option>
                      <option value="2018">2018</option>
                      <option value="2019">2019</option>
                      <option value="2020">2020</option>
                    </select>
                  </td>
                </tr>
                <tr>
                  <td class="text1">Nome do Cartão (Só para Plus):</td>
                </tr>
                <tr>
                  <td>
                    <label for="nome"></label>
                    <input type="text" name="nome" id="nome" />
                  </td>
                </tr>
                <tr>
                  <td align="center">
                    <input name="button" type="submit" class="textos" id="button" value="Gerar" />
                  </td>
                </tr>
              </table>
            </form>
          </td>
          <td width="5%" rowspan="3">&nbsp;</td>
        </tr>
        <tr>
          <td height="24">&nbsp;</td>
        </tr>
      </table>
    </td>
    <td width="5%" rowspan="3">&nbsp;</td>
  </tr>
  <tr>
    <td height="24" class="text1">&nbsp;</td>
  </tr>
</table>
</td>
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
