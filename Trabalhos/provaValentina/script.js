async function listarProdutos() {
  const res = await fetch('listar_produtos.php');
  const produtos = await res.json();

  const tabela = document.getElementById('tabela-produtos');
  tabela.innerHTML = '';

  produtos.forEach((p) => {
    const tr = document.createElement('tr');

    const tdNome = document.createElement('td');
    tdNome.textContent = p.nome;

    const tdPreco = document.createElement('td');
    tdPreco.textContent = 'R$ ' + Number(p.preco).toFixed(2);

    tr.appendChild(tdNome);
    tr.appendChild(tdPreco);
    tabela.appendChild(tr);
  });
}

document.getElementById('form-produto').addEventListener('submit', async (e) => {
  e.preventDefault();

  const produto = {
    nome: document.getElementById('nome').value,
    preco: document.getElementById('preco').value
  };

  //const params = new URLSearchParams(produto);

  try {
    //const res = await fetch('cadastrar_produto.php?' + params.toString());
    const res = await fetch('cadastrar_produto.php?nome=' + produto.nome + '&preco=' + produto.preco);
    const dados = await res.json();
    console.log(dados);

    if (dados.sucesso) {
        alert(dados.mensagem);
        e.target.reset();

        const tabela = document.getElementById('tabela-produtos');
        const tr = document.createElement('tr');

        const tdNome = document.createElement('td');
        tdNome.textContent = dados.produto.nome;

        const tdPreco = document.createElement('td');
        tdPreco.textContent = 'R$ ' + Number(dados.produto.preco).toFixed(2);

        tr.appendChild(tdNome);
        tr.appendChild(tdPreco);
        tabela.appendChild(tr);
    } else {
      alert('Erro: ' + dados.mensagem);
    }
  } catch (erro) {
    alert('Falha na comunicação com o servidor.');
  }
});

listarProdutos();