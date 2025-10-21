<?php
  class Data{
    private string $dia;
    private string $mes;
    private string $ano;

    public function __construct(string $dia = "", string $mes  = "", string $ano = "") {
      if($dia != "" && $mes != "" && $ano != "") {
        $this->setDia($dia);
        $this->setMes($mes);
        $this->setAno($ano);
      }
    }

    public function validaDiaMes($dia):bool {
      if(strlen($dia) == 2) {
        return true;
      }
      return false;
    }

    public function validaAno($ano):bool {
      if(strlen($ano) == 4) {
        return true;
      }
      return false;
    }

    public function setDia($dia):void {
      if($this->validaDiaMes($dia)) {
        $this->dia = $dia;
      } else {
        die("Dia inválido. Aplicação encerrada.");
      }
    }

    public function setMes($mes):void {
      if($this->validaDiaMes($mes)) {
        $this->mes = $mes;
      } else {
        die("Mês inválido. Aplicação encerrada.");
      }
    }

    public function setAno($ano):void {
      if($this->validaAno($ano)) {
        $this->ano = $ano;
      } else {
        die("Ano inválido. Aplicação encerrada.");
      }
    }

    public function getDataBR():string {
      return "{$this->dia}/{$this->mes}/{$this->ano}";
    }

  }
?>