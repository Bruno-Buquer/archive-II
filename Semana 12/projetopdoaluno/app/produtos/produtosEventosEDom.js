import { listar, obter, salvar, remover } from "./produtosRequisicoes.js";
let btnEditar, btnExcluir = null;

//Ao carregar a página
document.addEventListener('DOMContentLoaded', async () => {
  let registros = await listar();
  console.log(registros);
  montarTabela(registros);
}); //Fim de Ao carregar a árvore do DOM

//registrar evento submit do FORM
const formProduto = document.querySelector("#form-produtos");
formProduto.addEventListener("submit", async (e) => {
  e.preventDefault();
  let produto = {
    id: document.querySelector("#id").value,
    descricao: document.querySelector("#descricao").value,
    precoDeCusto: document.querySelector("#precoDeCusto").value
  }

  await salvar(produto);
  formProduto.reset();
  document.querySelector("#id").value = '';
  let registros = await listar();
  montarTabela(registros);
})

// Quando eu apertar o botão de EDITAR ou EXCLUIR no TBODY
document.querySelector("#tbl-produtos tbody").addEventListener("click", async (e) => {
  const alvo = e.target;
  if(alvo.tagName === 'BUTTON') {
    const botao = alvo;
    const id = botao.dataset.id;
    if(botao.textContent.trim() === '[EDITAR]') {
      let produto = await obter(id);
      document.querySelector("#id").value = produto.id;
      document.querySelector("#descricao").value = produto.descricao
      document.querySelector("#precoDeCusto").value = produto.precoDeCusto;
    } else if (botao.textContent.trim() === '[EXCLUIR]') {
      let produto = {id: id};
      await remover(produto);
      let registros = await listar();
      montarTabela(registros);
    }
  }
})

//Funções auxiliares para montar o DOM
function montarTabela (registros) {
  const tabela = document.querySelector("#tbl-produtos tbody");
  //Reseta a tabela - Enquanto o elemento tbody tiver um filho, remova este filho
  while (tabela.firstChild) tabela.removeChild(tabela.firstChild);
  //Criação da Tabela
  registros.forEach(registro => {
    const linha = document.createElement('tr');

    const colunaID = document.createElement('td');
    colunaID.textContent = registro.id;
    const colunaDescricao = document.createElement('td');
    colunaDescricao.textContent = registro.descricao;
    const colunaPrecoDeCusto = document.createElement('td');
    colunaPrecoDeCusto.textContent = registro.precoDeCusto;

    //Criação dos botões - recebe rótulo e id ao qual deve ser vinculado
    btnEditar = criaEDevolveBotao('[EDITAR]', registro.id);
    btnExcluir = criaEDevolveBotao('[EXCLUIR]', registro.id);
    const colunaAcoes = document.createElement('tr');
    colunaAcoes.append(btnEditar, btnExcluir);

    linha.append(colunaID, colunaDescricao, colunaPrecoDeCusto,colunaAcoes)
    tabela.appendChild(linha);
  });
}

function criaEDevolveBotao (rotulo, id) {
  const botao = document.createElement('button');
  botao.textContent = rotulo;
  botao.dataset.id = id;
  return botao;
}