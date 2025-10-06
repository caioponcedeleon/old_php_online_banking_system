<?
ini_set( "display_errors", 0);

$real   	= "1";
//---- Real > Flupus
$flupus 	= "71.9424460432";
$conversao	= $_POST['conversao'];
$amount 	= $_POST['Amount'];
$exchange 	= $_POST['Exchange'];

switch ($conversao)
{
case "real":
  $muldiv  = "$flupus"/"$real";
  $mulconv = "$muldiv"*"$amount";
  break;
case "flupus":
  $muldiu  = "$real"/"$flupus";
  $mulconu = "$muldiu"*"$exchange";
  break;
}

?><div class="fxborder"> <div
class="fxheader">Conversão</div> 

<table width="308" border="0">
  <tr>
    <td width="137" align="center"><span class="fx"><b>BRL - Real Brasileiro (R$):</b></span></td>
    <td width="37" align="center" rowspan="3"><h1>=</h1></td>
    <td width="112" align="center"><b>FLP - Flupus (F$):</b></td>
  </tr>
  
  <tr>
    <td align="center"><span class="fx">
     <form method="post" action=""> <table align="center" width="200" border="0">
  <tr>
    <td align="center"><input name="Amount" value="<?
switch ($conversao){
case "real":
	if("$amount" != ""){
	echo "$amount";
}else{
	echo "1";
}
 break;
case "flupus":
	echo "$mulconu";
  break;
}
?>"
maxlength="15" size="15" class="fx" />
      <input name="conversao" type="hidden" id="conversao" value="real"></td>
    </tr><tr>
    <td align="center"><input name="calc2" value="R$ &gt; F$" type="submit"
onClick="temp(this.form)" class="fxsubmit" /></td>
    </tr>
</table></form>
    </span></td>
    
    <td align="center"><span class="fx">
      <form method="post" action=""> <table align="center" width="200" border="0">
  <tr>
    <td align="center"><input name="Exchange" value="<?
	switch ($conversao){
case "flupus":

	if("$exchange" != ""){
	echo "$exchange";
}else{
	echo "1";
}
 break;
case "real":
	echo "$mulconv";
  break;
}	 
	 
	 ?>" size="15" />
      <input name="conversao" type="hidden" id="conversao" value="flupus"></td>
    </tr><tr>
    <td align="center"><input name="calc" value="F$ &gt; R$" type="submit"
onClick="temp(this.form)" class="fxsubmit" /></td>
    </tr>
</table></form>
    </span></td>
  </tr>
</table>
</div>
