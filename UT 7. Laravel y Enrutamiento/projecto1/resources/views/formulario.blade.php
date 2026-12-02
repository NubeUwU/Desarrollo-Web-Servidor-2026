<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST" action="{{ route('operacion.resultado') }}">
        @csrf   
        <h1>Calculadora</h1>
        <label for="num1">Número 1:</label>
        <input type="number" name="num1" id="num1" required>
        <br><br>
        <label for="num2">Número 2:</label>
        <input type="number" name="num2" id="num2" required>
        <br><br>
        <label for="operacion">Operación:</label>

        <button type="submit" name="operacion" value="suma">Sumar</button>  
        <button type="submit" name="operacion" value="resta">Restar</button>
        <button type="submit" name="operacion" value="multiplicacion">Multiplicar</button>
        <button type="submit" name="operacion" value="division">Dividir</button>
        
        <br><br>
        <button type="submit">Calcular</button>
    </form>
</body>
</html>