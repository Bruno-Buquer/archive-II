function montarSubLista (array) {
  const subUl = document.createElement("ul");
  array.forEach((item) => {
    let subLi = document.createElement("li");
    subLi.textContent = typeof item === "string" ? item : item.ator;
    subUl.appendChild(subLi);
  });
  return subUl;
}

export function ExibirFilmes(filmes) {
  const vitrine = document.querySelector("#vitrine");
  vitrine.textContent = "";
  let delay = 0;

  filmes.forEach((filme) => {
    const card = document.createElement("div");
    card.className = "filme-card";
    card.style.animationDelay = `${delay}s`;

    const ul = document.createElement("ul");

    let DadosFilme = Object.entries(filme);
    DadosFilme.forEach(([chave, valor]) => {
      let li = document.createElement("li");
      let strong = document.createElement("strong");
      strong.textContent = chave + ": ";
      li.append(strong);

      if (chave === "dataLancamento") {
        li.innerHTML += valor.dia + " - " + valor.pais;
      }
      //Para caso seja uma lista dentro da lista
      else if (Array.isArray(valor)) {
        let subUl = montarSubLista(valor);
        li.append(subUl);
      } else {
        li.innerHTML += valor;
      }

      ul.appendChild(li);
    });

    card.appendChild(ul);
    vitrine.appendChild(card);

    delay += 0.2;
  });
}