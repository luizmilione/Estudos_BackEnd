// Código simples que apenas faz o crud de um objeto com nome (e id)
// // em um array que é inicializado a cada execução

const express = require('express')

const app = express()
app.use(express.json())
port = 3000

app.listen(port, () => {
    console.log('Servidor rodando na porta ' + port)
})

let users = []
let nextId = 1

// Rota que retorna todos os usuários do programa
app.get('/users', (req, res) => {
    res.status(200).send(users)
})

// Rota que retorna apenas um usuário
app.get('/users/:id', (req, res) => {
    const userId = parseInt(req.params.id)
    const user = users.find(u => u.id === userId)

    if(!user){
        return res.status(404).json({message: 'Usuário não encontrado'})
    }

    res.status(200).json(user)
})

// Rota post que adiciona um usuário no programa
app.post('/users', (req, res) => {
    const { nome } = req.body
    
    if(!nome){
        return res.status(400).json({message: 'Nome não especificado'})
    }

    const newUser = {id: nextId++, nome: nome}
    users.push(newUser)

    res.status(201).json(newUser)
})

// Rota put que atualiza um usuário específico do programa
app.put('/users/:id', (req, res) => {
    const { nome } = req.body

    if(!nome){
        return res.status(400).json({message: 'Nome não especificado'})
    }
    
    const userId = parseInt(req.params.id)
    const userIndex = users.findIndex(u => u.id === userId)

    if(userIndex == -1){
        return res.status(404).json({message: 'Usuário não encontrado'})
    }

    users[userIndex].nome = nome

    return res.status(200).json(users[userIndex])
})

// Rota que exclui um usuário do programa
app.delete('/users/:id', (req, res) => {
    const userId = parseInt(req.params.id)
    const userIndex = users.findIndex(u => u.id === userId)

    if(userIndex == -1){
        return res.status(404).json({message: 'Usuário não encontrado'})
    }

    deleted = users.splice(userIndex, 1)

    return res.status(204).json(deleted)
})
