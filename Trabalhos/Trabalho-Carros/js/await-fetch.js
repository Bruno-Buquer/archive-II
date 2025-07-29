import { ExibirCarros } from "./exibirCarros.js";

const botão = document.querySelector("#button-carros");

async function CarregaFilmes() {
  try {
    const carros = await fetch("./veiculos.json");
    const DadosCarros = await carros.json();
    return await DadosCarros;
  } catch (error) {
    console.error("Erro: ", error);
  }
}

botão.addEventListener("click", async function () {
  const DadosCarros = await CarregaFilmes();
  ExibirCarros(DadosCarros);
});
