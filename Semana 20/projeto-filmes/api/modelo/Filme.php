<?php
  class Filme {
    public string $titulo;
    public int $anoDeLancamento;
    public float $somaDasAvaliacoes = 0;
    public int $totalDeAvaliacoes = 0;
    public bool $incluidoNoPlano = false;

    function exibeFichaTecnica():void {
      echo "Título: {$this->titulo}<br/>";
      echo "Ano de lançamento: {$this->anoDeLancamento}<br/>";
      $incluido = ($this->incluidoNoPlano)?"SIM":"NÃO";
      echo "Incluido no plano: {$incluido}<br/>";
    }

    function avalia(float $nota):void {
      if($nota<0 || $nota>10){
        echo "A nota deve estar entre 0 e 10.<br/>";
        return; //Early Return
      }
      $this->somaDasAvaliacoes += $nota;
      $this->totalDeAvaliacoes++;
    }

    function obtemAvaliacoes():float {
      return ($this->somaDasAvaliacoes / $this->totalDeAvaliacoes);
    }

    function incluirNoPlano():void {
      $this->incluidoNoPlano = true;
    }

    function retirarNoPlano():void {
      $this->incluidoNoPlano = false;
    }
  }
?>