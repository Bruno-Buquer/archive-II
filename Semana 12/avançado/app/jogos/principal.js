import { listar, salvar, remover, obter } from "./requisicoes.js";
//Botões  que serão cirados e utilizados em cada linha da tabela
let bntEditar, bntExcluir = null;

//Ao carregar a árvore do DOM
document.addEventListener("DOMContentLoaded", async () => {
    let registros = await listar();
    console.log(registros);
    montarTabela(registros);

    //registrar evento submit do FORM
    const formJogo = document.querySelector("#form-jogos");
    formJogo.addEventListener("submit", async (e) => {
        e.preventDefault();
        let jogo = {
            id: document.querySelector("#id").value,
            nome: document.querySelector("#nome").value,
            genero: document.querySelector("#genero").value,
            preco: document.querySelector("#preco").value,
            plataforma: document.querySelector("#plataforma").value
        }

        await salvar(jogo);
        formJogo.reset();
        document.querySelector("#id").value = '';
        let registros = await listar();
        montarTabela(registros);
    })

    //Declarar eventos do corpo da tabela (click em EDITAR ou EXCLUIR)
    document.querySelector("#tbl-jogos tbody").addEventListener("click", async (e) => {
        const botao = e.target;
        const id = botao.dataset.id;
        if(botao.textContent.trim() === '[EDITAR]') {
            let jogo = await obter(id);
            console.log(jogo);
            document.querySelector("#id").value = jogo.id;
            document.querySelector("#nome").value = jogo.nome;
            document.querySelector("#genero").value = jogo.genero;
            document.querySelector("#preco").value = jogo.preco;
            document.querySelector("#plataforma").value = jogo.plataforma;
        } else if(botao.textContent.trim() === '[EXCLUIR]') {
            let jogo = {id: id};
            await remover(jogo);
            let registros = await listar();
            montarTabela(registros);
        }
    })
}); //Fim de ao carregar a árvore do DOM

//Funções auxiliares para montagem do DOM
function montarTabela(registros) {
    const corpoTabela = document.querySelector("#tbl-jogos tbody");
    while (corpoTabela.firstChild) {
        corpoTabela.removeChild(corpoTabela.firstChild);
    }

    registros.forEach(registro => {
        const linha = montaLinha(registro);
        corpoTabela.appendChild(linha);
    });
}

function montaLinha({id, nome, genero, preco, plataforma}) {
    let tr = document.createElement('tr');
    const celulas = [id, nome, genero, preco, plataforma].map(texto => {
        const td = document.createElement('td');
        td.textContent = texto;
        return td;
    })
    bntEditar = criaBotao('[EDITAR]', id);
    bntExcluir = criaBotao('[EXCLUIR]', id);
    const td4 = document.createElement('td');
    td4.append(bntEditar, bntExcluir);
    tr.append(...celulas, td4);
    return tr;
}

function criaBotao(rotulo, valorId) {
    const botao = document.createElement('button');
    botao.textContent = rotulo;
    botao.dataset.id = valorId;
    return botao;
}