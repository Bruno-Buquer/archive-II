import { requisicao } from "../util.js";

export async function listar(){
    try{
        let resposta = await requisicao('GET', '../../api/controller/listarJogo.php');
        return await resposta.json();
    }catch(erro){
        alert(erro);
    }
}

export async function salvar(jogo){
    try{
        let resposta = null;
        if(!jogo.id>0)
            resposta = await requisicao('POST', '../../api/controller/inserirJogo.php', jogo);
        else
            resposta = await requisicao('PUT', '../../api/controller/alterarJogo.php', jogo);
        return await resposta.json();
    }catch(erro){
        alert(erro);
    }
}

export async function obter(id){
    try{
        let resposta = await requisicao('GET', '../../api/controller/obterJogo.php?id='+id);
        return await resposta.json();
    }catch(erro){
        alert(erro);
    }
}

export async function remover(jogo){
    try{
       await requisicao('DELETE', '../../api/controller/removerJogo.php?', jogo);
    }catch(erro){
        alert(erro);
    }
}