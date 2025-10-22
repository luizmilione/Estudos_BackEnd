const express = require('express')
//const { salvarDados } = require('./database_handler')
const app = express()

app.use((req, res, next) => {
    console.log(`[${new Date().toISOString()}] ${req.method} ${req.url}`)
    next()
})

app.use('/site', express.static('public'))

app.use(express.urlencoded({ extended: true }))

app.post('/formulario', (req, res) => {
    const nome = req.body.nome
    const email = req.body.email
    const usuario = {'id': nextId++, 'nome': nome, 'email': email}
    //salvarDados(usuario)
    usuarios.push(usuario)
    res.send(`Olá ${nome}, ${email} <br> Seja bem vindo!`)
})

app.get('/usuarios/:id', (req, res) => {
    const id = req.params.id
    const usuario = usuarios.find(u => u.id == id)
    if(!usuario){
        res.status(404).send("Usuário não encontrado")
    }
    res.json(usuario)
})

app.post('/usuarios/', (req, res) => {
    const nome = req.body.nome
    const usuario = usuarios.find(u => u.nome == nome)
    if(!usuario){
        res.status(404).send("Usuário não encontrado")
    }
    res.json(usuario)
})

app.post('/postProdutos/', (req, res) => {
    const nome = req.body.nome
    const preco = req.body.preco
    const id = nextProductId++
    const produto = {'id': id, 'nome': nome, 'preco': preco}
    produtos.push(produto)
    res.status(201).json(produto)
})

app.get('/getProdutos', (req, res) => {
    res.status(200).json(produtos)
})

app.listen(3000, ()=>console.log('Rodando na porta 3000'))

let usuarios = []
let nextId = 1
let produtos = []
let nextProductId = 1