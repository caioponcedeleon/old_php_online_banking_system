<?php
Prado::using('System.Web.UI.ActiveControls.*');

class Home extends TPage {
  public function converterClicado($sender, $param) {
    // verifica se os validadores foram satisfeitos
    if($this->Page->IsValid) {
      // pega o valor da taxa de câmbio para U$$1
      $valor = floatval($this->valorCorrente->Text);
      // pega o valor de dólares para converter
      $dolares = floatval($this->dolares->Text);
      // realiza a conversão e joga na legenda total
      $this->total->Text = $valor * $dolares;
    }
  }
}
?>
