<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rede Juvenal</title>
</head>
<body>
    <div>
        <h1>Cadastrar nova conta</h1>
        
        <form action="includes/formhandler.php" method="post">
            <input type="text" name='nome' placeholder='Digite seu nome'>
            <input type="password" name='senha' placeholder='Digite sua senha'>
            <input type="text" name='email' placeholder='Digite seu email'>
            <button type='submit'>Cadastrar</button>
        </form>
    </div>

    <div>
        <h1>Editar conta existente</h1>

        <form action="includes/editar.php" method="post">
            <input type="text" name='nome' placeholder='Digite seu nome'>
            <input type="password" name='senha' placeholder='Digite sua senha'>
            <input type="text" name='email' placeholder='Digite seu email'>
            <button type='submit'>Conluir</button>
        </form>        
    </div>

    <div>
        <h1>Excluir conta existente</h1>

        <form action="includes/excluir.php" method="post">
            <input type="password" name='senha' placeholder='Digite sua senha'>
            <input type="text" name='email' placeholder='Digite seu email'>
            <button type='submit'>Excluir</button>
        </form>        
    </div>

    <div>
        <h1>Procurar posts de um usuário</h1>

        <form action="procurar.php" method="post">
            <input type="text" name="usuario" placeholder="nome do usuário">
            <button>Pesquisar</button>
        </form>
    </div>
</body>
</html>