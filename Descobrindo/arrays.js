// Aqui estão as funções importantes para manipular arrays (listas) no JavaScript

let lista = ['item 1', 'item 2', 'item 3']
//----------------------------------------------------------------------------------
// Métodos que alteram o array original

// PUSH => Adiciona novos elementos no final do array e retorna seu novo tamanho
lista.push('item 4', 'item 5')

// POP => Remove o ultimo elemento do array e o retorna
lista.pop()

// SHIFT => Remove o primeiro elemento do array e o retorna
lista.shift()

// UNSHIFT => Adiciona elementos no inicio do array e retorna o seu novo tamanho
lista.unshift('Novo item 1', 'Novo item 2')

// SPLICE => Remove x elentos do array e pode adicionar novos elementos onde a deleção ocorreu
// (indice_inicial, nº_elementos_removidos, novos_elementos)
lista.splice(1, 1, 'Ainda mais novo elemento 2')

// REVERSE => Reverte o array
lista.reverse()

// SORT => Ordena o array com base em strings
lista.sort()
// SORT => Para ordenar com base nos números, .sort((a, b) => a - b)
console.log("lista: "+lista)
//-----------------------------------------------------------------------------------------
//Métodos que não alteram o array original
//SLICE => Recebe (a, b) e retorna um array com os elementos da posição a até b-1
let pedaco = lista.slice(2,4)
console.log(pedaco)

//JOIN => Recebe um array e transforma seus elementos em uma string. Pode receber uma string que será usada como separador
pedaco = lista.join()
console.log(pedaco +" é uma variavel "+ typeof(pedaco))

//INCLUDES => Verifica se um valor está na lista. Retorna verdadeiro ou falso
pedaco = lista.includes('item 1')
console.log(pedaco)

//INDEXOF => Retorna o indice onde o elemento está no array
pedaco = lista.indexOf('item 3')
console.log(pedaco)
//-----------------------------------------------------------------------------------------
// Métodos de iteração e callback
lista = [
    {id: 1,nome: 'Luiz', idade: 25},
    {id: 2,nome: 'Renata', idade: 24},
    {id: 3,nome: 'Vera', idade: 56},
    {id: 4,nome: 'Leandro', idade: 16}
]

//FOREACH => Recebe como parametro uma callback function. 
// //Essa arrow function recebe como parametro um item e pode tambem receber um indice.
// // // A cada iteração, um elemento do array é manuseado
lista.forEach((elemento, indice) => {
    lista[indice].idade = elemento.idade += 1
})
console.log(lista)

// MAP => Recebe como parametro uma callback function, e retorna um array novo
// // A arrow function é semelhante ao forEach.
// // Precisamos usar o spread para copiar os objetos do array original inves de referencia-los e alterar o array origial
pedaco = lista.map((pessoa) => ({
    ...pessoa,
    idade: pessoa.idade + 10
})
)

// FILTER => Recebe uma callback function e retorna um array novo com os elementos filtrados pela função
pedaco = lista.filter((pessoa) => pessoa.idade > 25)
console.log(pedaco)

// EVERY => Recebe uma callback function e retorna um booleano. True apenas se todos os elementos satisfazerem a condição
const is_everybory_maior = lista.every(pessoa => pessoa.idade > 18)
console.log(is_everybory_maior)

// SOME => Semelhante à EVERY, mas retorna true se pelo menos um elemento satisfaz a condição
const is_someone_maior = lista.some(pessoa => pessoa.idade > 18)
console.log(is_someone_maior)

// FIND => Recebe uma callback function e retorna o objeto que satisfaz a condição
pedaco = lista.find(pessoa => pessoa.nome == 'Luiz')
console.log(pedaco)

// FINDINDEX => Semelhante ao FIND, recebe uma callback function mas retorna o indice do objeto que satisfaz a condição
pedaco = lista.findIndex(pessoa => pessoa.nome == 'Renata')
console.log('O objeto no indice ' + pedaco + ' é o ' + lista[pedaco].nome)

let idades = lista.map(pessoas => pessoas.idade)
console.log(idades)
// REDUCE => Recebe uma callback function com no mínimo 2 parametros. (carregado, atual) ou (total, atual)
//  // O primeiro será o retorno da chamada anterior e o primeiro será o valor atual do array
pedaco = idades.reduce((total, atual) => {
    return total + atual
}) //Soma de todos os valores
console.log(pedaco)
pedaco = idades.reduce((total, atual) => {
    if (atual > total) {
        return atual
    } else {
        return total
    }
}) //O maior valor da lista