<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST" action="{{ route('operacion.resultadoBinario') }}">
        @csrf   
        <h1>Calculadora Binaria</h1>
        <label for="num1">Número 1:</label>
        <input type="number" name="num1" id="num1" required>
        <br><br>
        <input type="submit" name="operacion" value="Decimal a Binario">
    </form>
</body>
</html>
