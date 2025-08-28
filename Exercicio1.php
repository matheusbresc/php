<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 1 - Adição Condicional</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }
        .container {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            width: 400px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.2);
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        input[type="number"], button {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
        }
        button {
            background: #667eea;
            color: white;
            border: none;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #5563c1;
        }
        .resultado {
            margin-top: 20px;
            padding: 15px;
            border-radius: 8px;
            background: #f1f8e9;
            border-left: 5px solid #4caf50;
            font-size: 18px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Adição Condicional</h1>
        <form method="get">
            <input type="number" name="numero1" placeholder="Digite o primeiro número" required>
            <input type="number" name="numero2" placeholder="Digite o segundo número" required>
            <button type="submit">Calcular</button>
        </form>

        <?php
            if (isset($_GET["numero1"]) && isset($_GET["numero2"])) {
                $num1 = $_GET["numero1"];
                $num2 = $_GET["numero2"];

                $soma = $num1 + $num2;

                if ($soma > 20) {
                    $resultado = $soma + 8;
                } else {
                    $resultado = $soma - 5;
                }

                echo "<div class='resultado'>Resultado final: <strong>$resultado</strong></div>";
            }
        ?>
    </div>
</body>
</html>
