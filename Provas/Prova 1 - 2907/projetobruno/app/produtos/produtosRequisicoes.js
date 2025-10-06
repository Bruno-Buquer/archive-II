import { verificaErros } from "../utilErrosDoServidor.js";

export async function listar(){
    const uri = '../../api/controller/listar.php';
    try{
        let resposta = await fetch(uri);
        await verificaErros( resposta );
        return await resposta.json();
    }catch( erro ){
        alert(erro);
    }
}

export async function inserir( produto ){
    const uri = '../../api/controller/inserir.php';
    try{
        const opcoes = {
            method: 'POST',
            body: JSON.stringify(produto)
        }
        let resposta = await fetch(uri, opcoes);
        await verificaErros( resposta );
        return await resposta.json();
    }catch( erro ){
        alert(erro);
    }
}