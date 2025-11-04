<?php
  class Pessoa {
    private string $nome;
    private int $idade;

    public function __construct(string $nome, int $idade) {
      $this->setNome($nome);
      $this->setIdade($idade);
    }

    private function setNome(string $nome):void {
      $this->nome = $nome;
    }

    public function getNome():string {
      return $this->nome;
    }

    private function setIdade(int $idade):void {
      $this->idade = $idade;
    }

    public function getIdade():int {
      return $this->idade;
    }

    public function fazAniversario():void {
      $this->idade++;
    }

    public function exibeDados():void {
      echo "Nome: {$this->getNome()}<br/>";
      echo "Idade: {$this->getIdade()}<br/><br/>";
    }
  }

  class Porta {
    private bool $aberta;
    private string $cor;
    private float $largura;
    private float $altura;

    public function __construct(string $cor, float $largura, float $altura) {
      $this->cor = $cor;
      $this->largura = $largura;
      $this->altura = $altura;
      $this->aberta = false;
    }

    public function abre():void {
      $this->aberta = true;
    }

    public function fecha():void {
      $this->aberta = false;
    }

    public function pinta(string $cor):void {
      $this->cor = $cor;
    }

    public function estaAberta():bool {
      return $this->aberta;
    }

    public function exibeDados():void {
      $estado = $this->estaAberta() ? "Aberta" : "Fechada";
      echo "Porta: {$estado}, Cor: {$this->cor}, Dimensões: {$this->largura}x{$this->altura}<br/>";
    }
  }

  class Casa {
    private string $cor;
    private Pessoa $proprietario;
    private int $totalDePortas = 0;
    private array $portas;
    // private Porta $porta1;
    // private Porta $porta2;

    public function __construct(string $cor, Pessoa $proprietario) {
      $this->cor = $cor;
      $this->proprietario = $proprietario;
      $this->portas = array();
    }

    public function pinta(string $cor):void {
      $this->cor = $cor;
    }

    // public function setPortas(Porta $porta1, Porta $porta2):void {
    //   $this->porta1 = $porta1;
    //   $this->porta2 = $porta2;
    // }

    public function adicionaPorta(Porta $p):void {
      Array_push($this->portas, $p);
      $this->totalDePortas++;
    }

    public function quantasPortasEstaoAbertas():int {
      $abertas = 0;
      // if ($this->porta1->estaAberta()) $abertas++;
      // if ($this->porta2->estaAberta()) $abertas++;
      foreach($this->portas as $porta) 
        if($porta->estaAberta()) $abertas++;
      return $abertas;
    }

    public function getTotalDePortas():int {
      return $this->totalDePortas;
    }

    public function exibeDados():void {
      echo "<h3>Casa</h3>";
      echo "Cor da casa: {$this->cor}<br/>";
      echo "Proprietário: {$this->proprietario->getNome()}<br/>";
      echo "Portas abertas: " . $this->quantasPortasEstaoAbertas() . " de um total de " . $this->getTotalDePortas()  ."<br/><br/>";
    }
  }
?>
