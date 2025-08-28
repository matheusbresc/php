<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 1</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .box {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            width: 300px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 15px;
        }
        input, button {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            background: #4caf50;
            color: #fff;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background: #45a049;
        }
        .res {
            margin-top: 15px;
            padding: 10px;
            background: #e8f5e9;
            border-left: 4px solid #4caf50;
        }
    </style>
</head>
<body>
    <div class="box">
        <h2>Somar Números</h2>
        <form method="get">
            <input type="number" name="n1" placeholder="Número 1" required>
            <input type="number" name="n2" placeholder="Número 2" required>
            <button type="submit">Calcular</button>
        </form>

        <?php
            if (isset($_GET["n1"]) && isset($_GET["n2"])) {
                $soma = $_GET["n1"] + $_GET["n2"];
                $res = $soma > 20 ? $soma + 8 : $soma - 5;
                echo "<div class='res'>Resultado: <b>$res</b></div>";
            }
        ?>
    </div>
</body>
</html>
