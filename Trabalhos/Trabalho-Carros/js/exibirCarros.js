function FazLinha (array, t) {
  let tr = document.createElement('tr');
  let DadosCarros = Object.values(array);
  DadosCarros.forEach(e => {
    let td = document.createElement('td');
    td.textContent = e;
    tr.append(td);
  });
  return tr;
}

export function ExibirCarros(carros) {
  const vitrine = document.querySelector("#vitrine");
  vitrine.textContent = '';
  const table = document.createElement('table');
  const titulos = {
    id: "Id", 
    marca: "Marca", 
    modelo: "Modelo",
    ano_modelo: "Ano do modelo",
    chassi: "Chassi"
  };
  const thead = document.createElement('thead');
  //Object.keys(carros[0])
  let tr = FazLinha(titulos, 'th');
  thead.append(tr);
  table.append(thead);
  const tbody = document.createElement('tbody');
  carros.forEach(car => {
    tr = FazLinha(car, 'td');

    tbody.append(tr);
    table.append(tbody);
  });
  vitrine.append(table);
}

// Não pode!!!
//  export function ExibirCarros(filmes) {
//     let lista = "";
//     let delay = 0;
  
//     filmes.forEach((filme) => {
//       let bloco = `
//         <div class="filme-card" style="animation-delay: ${delay}s;">
//           <ul>
//             <li><strong>Id: </strong>${filme.id}</li>
//             <li><strong>Título: </strong>${filme.titulo}</li>
//             <li><strong>Resumo: </strong>${filme.resumo}</li>
//             <li><strong>Lançamento: </strong>${filme.dataLancamento.dia} - ${filme.dataLancamento.pais}</li>
//             <li>
//               <strong>Gêneros: </strong>
//               <ul>
//                 ${filme.generos.map(genero => `<li>${genero}</li>`).join("")}
//               </ul>
//             </li>
//             <li>
//               <strong>Elenco: </strong>
//               <ul>
//                 ${filme.elenco.map(e => `<li>${e.ator}</li>`).join("")}
//               </ul>
//             </li>
//           </ul>
//         </div>
//       `;
//       lista += bloco;
//       delay += 0.2;
//     });
  
//     document.querySelector("#vitrine").innerHTML = lista;
// }