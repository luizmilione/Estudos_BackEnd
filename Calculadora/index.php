<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora</title>
</head>
<body>
    <form action="calculate.php" method="post">
        <label for="num1">Digite um número</label>
        <input type="number" name="num1" placeholder="Digite">
        <select name="operador">
            <option value="add">+</option>
            <option value="sub">-</option>
            <option value="mult">*</option>
            <option value="div">/</option>
        </select>
        <label for="num2">Digite um número</label>
        <input type="number" name="num2" placeholder="Digite">
        <button type="submit">=</button>
    </form>
</body>
</html>