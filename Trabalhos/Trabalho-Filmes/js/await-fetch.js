import { ExibirFilmes } from "./exibirFilmes.js";

const botão = document.querySelector("#button-filmes");

async function CarregaFilmes() {
  try {
    const filmes = await fetch("./filmes.json");
    const DadosFilmes = await filmes.json();
    return await DadosFilmes;
  } catch (error) {
    console.error("Erro: ", error);
    document.querySelector("#vitrine").innerHTML = error;
  }
}

botão.addEventListener("click", async function () {
  const DadosFilmes = await CarregaFilmes();
  ExibirFilmes(DadosFilmes.filmes);
});
