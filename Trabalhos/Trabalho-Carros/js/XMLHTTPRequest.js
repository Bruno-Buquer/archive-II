import { ExibirCarros } from "./exibirCarros.js";

const botão = document.querySelector("#button-carros");

function fcSucesso (DadosCarros) {
  ExibirCarros(DadosCarros);
}

function fcErro (erroMsg) {
  console.error("Erro ao carregar carros:", erroMsg);
  document.querySelector("#vitrine").textContent = erroMsg;
}

function CarregaCarrosComXHR(fcSucesso, fcErro) {
  const xhr = new XMLHttpRequest();
  xhr.open("GET", "./veiculos.json", true);

  xhr.onreadystatechange = function () {
    if(xhr.readyState === 4) {
        if (xhr.status >= 400 && xhr.status < 500) 
          fcErro('Erro de domínio: ' + xhr.status + ' - ' + xhr.statusText);
        else if (xhr.status >= 500)
          fcErro('Erro de servidor: ' + xhr.status + ' - ' + xhr.statusText);
        else if (xhr.status === 200 || xhr.status === 201 || xhr.status === 204 || xhr.status === 304) {
          //Transforme a resposta (JSON em formato texto) para um objeto JSON, ou seja, um objeto literal javascript
          const DadosCarros = JSON.parse(xhr.responseText);
          fcSucesso(DadosCarros);
        } else {
          fcErro('Erro desconhecido' + xhr.status + ' - ' + xhr.statusText);
        }
    }

  };

  xhr.send();
}

botão.addEventListener("click", function () {
  CarregaCarrosComXHR(fcSucesso, fcErro);
});