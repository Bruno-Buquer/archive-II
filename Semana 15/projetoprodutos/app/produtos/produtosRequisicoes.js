import { verificaErros } from "../utilErrosDoServidor.js";

export async function listar () {
  const uri = "../../api/controller/listar.php";
  try {
    let registros = await fetch (uri);
    verificaErros(registros);
    return await registros.json();
  } catch ( erro ) {
    alert(erro);
  }
};

export async function inserir(registro) {
  const uri = "../../api/controller/inserir.php";
  try {
    const opcoes = {
      method: 'POST',
      body: JSON.stringify(registro)
    };
    let registros = await fetch (uri, opcoes);
    verificaErros(registros);
    return await registros.json();
  } catch ( erro ) {
    alert(erro);
  }
}