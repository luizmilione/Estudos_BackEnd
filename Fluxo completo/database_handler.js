const fs = require('fs').promises
const banco_dados = 'Banco de dados.json'

async function salvarDados(dados) {
    try {
        await fs.writeFile(dados)
    }
    catch (erro){
        console.log(erro)
    }
}

async function lerDados() {
    console.log("lendo dados");

    // O 'conteudoString' é o valor retornado pela promise de readFile
    const usuarios = await fs.readFile(banco_dados, 'utf-8')
        .then(conteudoString => {
            console.log("dados lidos");
            // Adiciona o passo de conversão e retorna o array
            return JSON.parse(conteudoString);
        })
        .catch(erro => {
            console.error("Erro ao ler ou processar o JSON:", erro);
            return []; // Retorna um array vazio em caso de erro para evitar quebrar a aplicação
        });

    console.log("Tipo de dados após processamento:", typeof usuarios);
    // Agora 'usuarios' é um ARRAY de objetos!
    return usuarios;
}

module.exports = { salvarDados, lerDados }