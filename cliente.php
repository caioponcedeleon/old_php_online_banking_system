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
            <td colspan="4" class="text1"><h1>Olá <?php echo "$nome"; ?>!</h1><h3>Sua conta atualmente é: <?php echo "$tipo"; ?></h3></td>
          </tr>
          <tr>
            <td width="5%" rowspan="3">&nbsp;</td>
            <td width="40%">
              <table background="Imagens/tablas.png" class="borda" width="100%" border="0">
                <tr>
                  <td width="5%">&nbsp;</td>
                  <td width="80%">&nbsp;</td>
                  <td width="5%">&nbsp;</td>
                </tr>
                <tr>
                  <td height="87">&nbsp;</td>
                  <td class="text1">
                    <table width="200" border="0">
                      <tr>
                        <td width="31"><img src="Imagens/saldoicon.png" /></td>
                        <td width="153"><b>Credito:</b></td>
                      </tr>
                    </table>
                    <br />
                    Saldo Atual: F$ <?php echo "$credit"; ?>
                    <p>
                      <li><a href="extrato.php" style="text-decoration:none; color:#000;">Veja seu extrato</a></li>
                      <li><a href="transfer.php" style="text-decoration:none; color:#000;">Transferir saldo</a></li>
                      <li><a href="faqcard.php" style="text-decoration:none; color:#000;">Como conseguir mais saldo?</a></li>
                    </p>
                  </td>
                  <td>&nbsp;</td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                </tr>
              </table>
            </td>
            <td width="40%">
              <table background="Imagens/tablas.png" class="borda" width="100%" border="0">
                <tr>
                  <td width="5%">&nbsp;</td>
                  <td width="80%">&nbsp;</td>
                  <td width="5%">&nbsp;</td>
                </tr>
                <tr>
                  <td height="87">&nbsp;</td>
                  <td class="text1">
                    <table width="200" border="0">
                      <tr>
                        <td width="31"><img src="Imagens/infoicon.png" /></td>
                        <td width="153"><b>Informações:</b></td>
                      </tr>
                    </table>
                    <br />
                    Nome: <?php echo "$nome"; ?>
                    <br />
                    Endereço: <?php echo "$endere"; ?>, <?php echo "$estado"; ?>, <?php echo "$pais"; ?>
                    <br />
                    Data da conta: <?php echo "$idade"; ?>
                    <br />
                    Seu emaili: <?=$emaili; ?>
                    <p>
                      <li><a href="editconta.php" style="text-decoration:none; color:#000;">Editar informações</a></li>
                    </p>
                  </td>
                  <td>&nbsp;</td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                </tr>
              </table>
            </td>
            <td width="5%" rowspan="3">&nbsp;</td>
          </tr>
          <tr>
            <td height="24">
              <table background="Imagens/tablas.png" class="borda" width="100%" border="0">
                <tr>
                  <td width="5%">&nbsp;</td>
                  <td width="80%">&nbsp;</td>
                  <td width="5%">&nbsp;</td>
                </tr>
                <tr>
                  <td height="87">&nbsp;</td>
                  <td class="text1">
                    <table width="200" border="0">
                      <tr>
                        <td width="31"><img src="Imagens/cardicon.png" /></td>
                        <td width="153"><b>Seu cartão:</b></td>
                      </tr>
                    </table>
                    <br />
                    Tipo: <?php echo "$tipo"; ?><br />
                    <p>
                    <li>
                      <a href="vantag<?php echo "$tipo"; ?>.php" style="text-decoration:none; color:#000;">Veja as vantagens de seu cartão</a>
                    </li>
                    <li>
                      <a href="faqcard.php" style="text-decoration:none; color:#000;">Dúvidas sobre o cartão</a>
                    </li>
                    <?php 
                      if($tipo != "plus"){
                        echo '<li><a href="faqcard.php" style="text-decoration:none; color:#000;">Como conseguir um cartão plus?</a></li>';
                      }
                    ?>
                    </p>
                  </td>
                  <td>&nbsp;</td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                </tr>
              </table>
            </td>
            <td>
              <table background="Imagens/tablas.png" class="borda" width="100%" border="0">
                <tr>
                  <td width="5%">&nbsp;</td>
                  <td width="80%">&nbsp;</td>
                  <td width="5%">&nbsp;</td>
                </tr>
                <tr>
                  <td height="87">&nbsp;</td>
                  <td class="text1"><table width="200" border="0">
                <tr>
                  <td width="31"><img src="Imagens/conqicon.png" /></td>
                  <td width="153"><b>Conquistas:</b></td>
                </tr>
              </table>
              <br />
              <table width="100%" border="0">
                <tr>
                  <?php
                    $query_conq = "SELECT * FROM vouchers WHERE ncartao = ? ORDER BY data DESC LIMIT 5";
                    $stmt_conq= $mysqli->prepare($query_conq);
                    $stmt_conq->bind_param('i', $login_ncartaou);
                    $stmt_conq->execute();
                    $res_conq = $stmt_conq->get_result();
                    $nconquistas = $res_conq->num_rows;
                    if($nconquistas == 0){
                  ?>
                  <td class="text1">Você não possui conquistas :(</td>
                  <?php 
                    }else{
                      while($conquistas = $res_conq->fetch_array()){
                        $nomconq = $conquistas['nome'];
                        $linkconq= $conquistas['link'];
                        $infoconq= $conquistas['info'];
                        $valorconq = $conquistas['valor'];
                  ?>
                  <td align="center">
                    <img src="Imagens/conquistas/<?php echo "$linkconq"; ?>.gif" title="<?php echo "$nomconq"; ?> - <?php echo "$infoconq"; ?> - F$ <?php echo "$valorconq"; ?>" />
                  </td>
                  <?php } } ?>
                  <td align="center">
                    <a href="emblemas.php" style="text-decoration:none; color:#000;">Ver<br />Mais</a>
                  </td>
                </tr>
                <tr>
                  <td colspan="6">
                    <li><a href="addconquista.php" style="text-decoration:none; color:#000;">Adicionar conquista</a></li>
                  </td>
                </tr>
              </table>
            </td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
          </tr>
        </table>
      </td>
    </tr>
    <tr>
      <td>
        <table background="Imagens/tablas.png" class="borda" width="100%" border="0">
          <tr>
            <td width="5%">&nbsp;</td>
            <td width="80%">&nbsp;</td>
            <td width="5%">&nbsp;</td>
          </tr>
          <tr>
            <td height="87">&nbsp;</td>
            <td class="text1">
              <table width="200" border="0">
                <tr>
                  <td width="60">
                    <img src="Imagens/mensicon.png" alt="" />
                  </td>
                  <td class="textnl">
                    <?php 
                      $query_mensnl = "SELECT * FROM mensagens WHERE destinatario = ? AND lido = '0'";
                      $stmt_mensnl= $mysqli->prepare($query_mensnl);
                      $stmt_mensnl->bind_param('s', $emaili);
                      $stmt_mensnl->execute();
                      $res_mensl= $stmt_mensnl->get_result();
                      $nmensagemnl= $res_mensl->num_rows;
                      if($nmensagemnl != ""){
                    ?>
                      <b><a title="Você tem <?=$nmensagemnl; ?> mensagem(ns) não lida(s)" style="text-decoration:none;">(<?php echo "$nmensagemnl"; ?>)</a></b>
                    <?php
                      }
                    ?>
                  </td>
                  <td width="130"><b>Mensagens:</b></td>
                </tr>
              </table>
              <table width="100%" border="0">
                <tr>
                  <td align="center">
                    <table width="100%" border="0">
                      <tr>
                        <td class="text1">Remetente</td>
                        <td class="text1">Titulo</td>
                        <td class="text1">Data</td>
                      </tr>
                      <?php
                        $query_mens = "SELECT * FROM mensagens WHERE destinatario = ? ORDER BY data DESC LIMIT 5";
                        $stmt_mens= $mysqli->prepare($query_mens);
                        $stmt_mens->bind_param("s", $emaili);
                        $stmt_mens->execute();
                        $res_mensl= $stmt_mens->get_result();

                        $nmensagem= $res_mensl->num_rows;
                        
                        if($nmensagem == 0){
                      ?>
                          <tr>
                            <td colspan="3" bgcolor="#999999" align="center" class="text1">Você não possui mensagens :(</td>
                          </tr>
                      <?php 
                        }else{
                          while($mensagem = $res_mensl->fetch_array()){

                          $id_mensagem  = $mensagem['id_mensagem'];
                          $remet_mens   = $mensagem['remetente'];
                          $data_mens    = $mensagem['data'];
                          $titulo_mens  = $mensagem['titulo'];
                        ?>
                          <tr>
                            <td bgcolor="#999999" class="text1">
                              <a href="lermensagem.php?id=<?=$id_mensagem; ?>" style="text-decoration:none; color:#000;"><?=$remet_mens; ?></a>
                            </td>
                            <td bgcolor="#999999" class="text1">
                              <a href="lermensagem.php?id=<?=$id_mensagem; ?>" style="text-decoration:none; color:#000;"><?=$titulo_mens; ?></a>
                            </td>
                            <td bgcolor="#999999" class="text1">
                              <a href="lermensagem.php?id=<?=$id_mensagem; ?>" style="text-decoration:none; color:#000;"><?=$data_mens; ?></a>
                            </td>
                          </tr>
                        <?php 
                          }
                        }
                      ?>
                    </table>
                  </td>
                </tr>
                <tr>
                  <td colspan="1">
                    <li><a href="caixadeentrada.php" style="text-decoration:none; color:#000;">Caixa de Entrada</a></li>
                    <li><a href="novamensagem.php" style="text-decoration:none; color:#000;">Criar nova mensagem</a></li>
                  </td>
                </tr>
              </table>
            </td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
          </tr>
        </table>
      </td>
      <td>
        <?php      
        if($adm != 0){        
          $query_mensnladm = "SELECT * FROM mensagens WHERE destinatario = 'administracao@bcm.ck' AND lido = '0'";
          $stmt_mensnladm  = $mysqli->prepare($query_mensnladm);
          $stmt_mensnladm->execute();
          $res_mensladm    = $stmt_mensnladm->get_result();
          $nmensagemnladm  = $res_mensladm->num_rows;

          echo '<table background="Imagens/tablas.png" class="borda" align="center" width="100%" border="0">
                  <tr>
                    <td width="5%">&nbsp;</td>
                    <td width="80%">&nbsp;</td>
                    <td width="5%">&nbsp;</td>
                  </tr>
                  <tr>
                    <td height="87">&nbsp;</td>
                    <td class="text1"><table width="200" border="0">
                    <tr>
                    <td width="31"><img src="Imagens/ferricon.png" alt="" /></td>
                    <td width="153"><b>Administração:</b></td>
                  </tr>
                </table>
                <li><a href="criarconta.php" style="text-decoration:none; color:#000;">Criar conta</a></li>
                <li><a href="listarcontas.php" style="text-decoration:none; color:#000;">Listar contas</a></li>
                <li><a href="gercartao.php" style="text-decoration:none; color:#000;">Gerar cartão</a></li>
                <li><a href="criarvoucher.php" style="text-decoration:none; color:#000;">Criar Voucher</a></li>
                <li><a href="listarvoucher.php" style="text-decoration:none; color:#000;">Ver vouchers disponíveis</a></li>
                <li><a href="addcreditos.php" style="text-decoration:none; color:#000;">Adicionar créditos</a></li>
                <li><a href="retcreditos.php" style="text-decoration:none; color:#000;">Retirar créditos</a></li>
                <li><a href="criarconquista.php" style="text-decoration:none; color:#000;">Criar conquista</a></li>
                <li><a href="novamensagemadm.php" style="text-decoration:none; color:#000;">Enviar mensagem da administração</a></li>
                <li><a href="caixadeentradaadm.php" style="text-decoration:none; color:#000;">Caixa de entrada administração';
                if($nmensagemnladm != ""){
                  echo "<b><a title='Você tem $nmensagemnladm; mensagem(ns) não lida(s)' style='text-decoration:none; color:#F00;'>($nmensagemnladm)</a></b>";
                }
                  echo '
                  </a></li>
                  </td>
                  <td>&nbsp;</td>
                  </tr>
                  <tr>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  </tr>
                  </table>';
        }
      ?>
      </td>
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