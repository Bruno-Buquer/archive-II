import { listar, inserir } from "./produtosRequisicoes.js"

//###########AQUI REGISTRAREMOS OS EVENTOS###################
//Ao carregar a árvore do DOM
document.addEventListener("DOMContentLoaded", async () => {
    let registros = await listar();
    montarTabela(registros);
})//Fim de Ao carregar a árvore do DOM

//registrar evento submit do FORM
let formProduto = document.querySelector("#form-produtos");
formProduto.addEventListener("submit", async (e) => {
    //Evitar o comportamento default caso haja um action
    e.preventDefault();
    //Montar um objeto literal produto com base nos campos do formulario
    let produto = {
        descricao: document.querySelector("#descricao").value,
        precoDeCusto: document.querySelector("#precoDeCusto").value
    }
    //chamar uma função assíncrona inserir em produtosRequisicoes.js
    await inserir(produto);
    //limpar o formulário (.reset()) e os campos hidden
    formProduto.reset();
    document.querySelector("#id").value = "";
    //Agora que temos um novo registro, buscar todos os registros no banco de dados
    let registros = await listar();
    // e montar novamente a tabela
    montarTabela(registros);
})//Fim de ao submeter form
//###########FIM DO REGISTRO DOS EVENTOS###################

//###########Funções auxiliares para montagem do DOM###############
function montarTabela (registros) {
    const corpoTabela = document.querySelector("#tbl-produtos tbody");
    while(corpoTabela.firstChild) corpoTabela.removeChild(corpoTabela.firstChild);
    
    registros.forEach(registro => {
        const linhaTabela = document.createElement('tr');

        const colunaID = document.createElement('td');
        colunaID.textContent = registro.id;
        const colunaDescricao = document.createElement('td');
        colunaDescricao.textContent = registro.descricao;
        const colunaPrecoCusto = document.createElement('td');
        colunaPrecoCusto.textContent = registro.precoDeCusto;

        linhaTabela.append(colunaID, colunaDescricao, colunaPrecoCusto);
        corpoTabela.appendChild(linhaTabela);
    });
}