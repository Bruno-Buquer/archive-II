const formAluno = document.querySelector('#formAluno');
formAluno.addEventListener('submit', event => {
  event.preventDefault();
  let aluno = {
    nome: document.querySelector('#nome').value,
    nota1: document.querySelector('#nota1').value,
    nota2: document.querySelector('#nota2').value
  };
  fetch("servidor/devolveResultado.php", {
    method: "POST",
    body: (aluno != null) ? JSON.stringify(aluno) : "",
    headers: {
      "Content-type": "application/json; charset=UTF-8"
    }
  })
  .then(resposta =>{
    if(resposta.status === 404){
      throw new Error("Página não encontrada");
    }
    if(resposta.status >= 500){
      throw new Error("Erro no servidor." + resposta.statusText);
    }
    if(!resposta.ok){
      throw new Error("Erro de domínio" + resposta.statusText);
    }
    return resposta;
  })
  .then(resposta => resposta.json())
  .then(aluno => {
    //Yosha!
    const secResultado = document.querySelector('#resultado');
    const cabeçalho = document.createElement('h2');
    cabeçalho.textContent = "Dado do aluno:";
    secResultado.append(cabeçalho, document.createElement('hr'));

    const ul = document.createElement('ul');
    secResultado.appendChild(ul);
    let li = document.createElement('li');
    li.innerHTML = "<strong>Nome: </strong>" + aluno.nome;
    ul.appendChild(li);

    li = document.createElement('li');
    li.innerHTML = "<strong>Media: </strong>" + aluno.media;
    ul.appendChild(li);

    li = document.createElement('li');
    li.innerHTML = "<strong>Grau: </strong>" + aluno.grau;
    ul.appendChild(li);
    

  })
  .catch(erro => document.querySelector('#erro').textContent = erro);
})