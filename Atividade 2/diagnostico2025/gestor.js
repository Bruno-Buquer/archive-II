import {geraOpcoes, trataResposta} from "./util.js";
import { montarResultado } from "./gestorAlunoUtil.js";
const $formAluno = document.querySelector("#formAluno");
$formAluno.addEventListener('submit', event => {
    event.preventDefault();
    let aluno = {
        nome: document.querySelector("#nome").value,
        nota1: document.querySelector("#nota1").value,
        nota2: document.querySelector("#nota2").value
    };
    const opcoes = geraOpcoes("POST", aluno);
    fetch("servidor/devolveResultado.php", opcoes)
    .then(resposta => {
        trataResposta(resposta);
        return resposta;
    })
    .then(resposta => resposta.json())
    .then(aluno => {
        // Deu tudo certo
        const $secResultado = document.querySelector("#resultado");
        montarResultado($secResultado, aluno, true);        
    })
    .catch(erro => document.querySelector("#erro").textContent = erro);
});

/*
const $formAluno = document.querySelector("#formAluno");
$formAluno.addEventListener('submit',event=>{
    event.preventDefault();
    let aluno = {
        nome: document.querySelector("#nome").value,
        nota1: document.querySelector("#nota1").value,
        nota2: document.querySelector("#nota2").value
    };
    const opcoes = {
        method:"POST",
        body: (aluno!=null)?JSON.stringify(aluno):"",
        headers:{
            "Content-Type":"application/json;charset=UTF-8"
        }
    };
    fetch("servidor/devolveResultado.php",opcoes)
    .then(resposta=>{
        if(resposta.status === 404)
            throw new Error("Página não encontrada");
        if(resposta.status >= 500)
            throw new Error("Erro do servidor. "+resposta.statusText);
        if( !resposta.ok)
            throw new Error("Erro de domínio. "+resposta.statusText);
        return resposta;
    })
    .then(resposta => resposta.json())
    .then(aluno =>{
        //Deu tudo certo
        montarResultado(aluno);
    })
    .catch(erro => document.querySelector("#erro").textContent = erro)
});

function montarResultado(aluno){
    const $secResultado = document.querySelector("#resultado");
        const $cabecalho = document.createElement('h2');
        $cabecalho.textContent = "Dados do aluno:";
        $secResultado.append($cabecalho, document.createElement('hr'));
        
        const $ul = document.createElement('ul');
        $secResultado.appendChild($ul);
        let $li = document.createElement('li');
        $li.innerHTML = "<strong>Nome: </strong>"+aluno.nome;
        $ul.appendChild($li);
        $li = document.createElement('li');
        $li.innerHTML = "<strong>Média: </strong>"+aluno.media;
        $ul.appendChild($li);
        $li = document.createElement('li');
        $li.innerHTML = "<strong>Grau: </strong>"+aluno.grau;
        $ul.appendChild($li);
}
*/