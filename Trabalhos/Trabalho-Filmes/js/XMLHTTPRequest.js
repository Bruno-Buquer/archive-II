import { ExibirFilmes } from "./exibirFilmes.js";

const botão = document.querySelector("#button-filmes");

function fcSucesso (DadosFilmes) {
  ExibirFilmes(DadosFilmes.filmes);
}

function fcErro (erroMsg) {
  console.error("Erro ao carregar filmes:", erroMsg);
  document.querySelector("#vitrine").textContent = erroMsg;
}

function CarregaFilmesComXHR(fcSucesso, fcErro) {
  const xhr = new XMLHttpRequest();
  xhr.open("GET", "./filmes.json", true);

  xhr.onreadystatechange = function () {
    if(xhr.readyState === 4) {
        if (xhr.status >= 400 && xhr.status < 500) 
          fcErro('Erro de domínio: ' + xhr.status + ' - ' + xhr.statusText);
        else if (xhr.status >= 500)
          fcErro('Erro de servidor: ' + xhr.status + ' - ' + xhr.statusText);
        else if (xhr.status === 200 || xhr.status === 201 || xhr.status === 204 || xhr.status === 304) {
          //Transforme a resposta (JSON em formato texto) para um objeto JSON, ou seja, um objeto literal javascript
          const DadosFilmes = JSON.parse(xhr.responseText);
          fcSucesso(DadosFilmes);
        } else {
          fcErro('Erro desconhecido' + xhr.status + ' - ' + xhr.statusText);
        }
    }

  };

  xhr.send();
}

botão.addEventListener("click", function () {
  CarregaFilmesComXHR(fcSucesso, fcErro);
});