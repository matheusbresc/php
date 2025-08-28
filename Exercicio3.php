<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 3</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f3f3;
            padding: 20px;
        }
        .box {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            max-width: 400px;
            margin: auto;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .campo {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input, select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #4caf50;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background: #45a049;
        }
        .res {
            margin-top: 15px;
            padding: 10px;
            border-radius: 6px;
        }
        .ok { color: green; font-weight: bold; }
        .no { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Verificação</h2>
        <form method="POST">
            <div class="campo">
                <label>Nome:</label>
                <input type="text" name="nome" required>
            </div>
            <div class="campo">
                <label>Sexo:</label>
                <select name="sexo" required>
                    <option value="">Selecione...</option>
                    <option value="F">Feminino</option>
                    <option value="M">Masculino</option>
                </select>
            </div>
            <div class="campo">
                <label>Idade:</label>
                <input type="number" name="idade" required>
            </div>
            <button type="submit">Verificar</button>
        </form>

        <?php
        if ($_POST) {
            $nome = htmlspecialchars($_POST['nome']);
            $sexo = $_POST['sexo'];
            $idade = (int)$_POST['idade'];

            echo "<div class='res'>";
            if ($sexo == "F" && $idade < 25) {
                echo "$nome: <span class='ok'>ACEITA</span>";
            } else {
                echo "$nome: <span class='no'>NÃO ACEITA</span>";
            }
            echo "</div>";
        }
        ?>
    </div>
</body>
</html>
