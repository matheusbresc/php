<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercício 6 - Mês do Ano</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex; justify-content: center; align-items: center;
            min-height: 100vh; margin: 0;
        }
        .box { 
            background: #fff; padding: 20px; border-radius: 12px; 
            box-shadow: 0 6px 20px rgba(0,0,0,0.1); 
            width: 350px; text-align: center;
        }
        h1 { color: #667eea; margin-bottom: 15px; }
        input[type="number"], input[type="submit"] {
            width: 100%; padding: 10px; margin: 8px 0;
            border-radius: 8px; border: 2px solid #ddd;
            font-size: 16px;
        }
        input[type="submit"] {
            background: #667eea; color: #fff; border: none; cursor: pointer;
        }
        input[type="submit"]:hover { background: #5a67d8; }
        .result { margin-top: 15px; padding: 10px; border-radius: 8px; }
        .ok { background: #e8f5e8; border-left: 4px solid #4caf50; }
        .error { background: #ffebee; border-left: 4px solid #f44336; color: #c62828; }
        .month { font-size: 1.5em; font-weight: bold; color: #667eea; }
    </style>
</head>
<body>
    <div class="box">
        <h1>Mês do Ano</h1>
        <form method="post">
            <input type="number" name="mes" min="1" max="12" placeholder="Digite de 1 a 12" required>
            <input type="submit" value="Verificar">
        </form>

        <?php
        if ($_POST) {
            $mes = (int)$_POST['mes'];
            $meses = [1=>"Janeiro","Fevereiro","Março","Abril","Maio","Junho",
                      "Julho","Agosto","Setembro","Outubro","Novembro","Dezembro"];

            if ($mes >= 1 && $mes <= 12) {
                echo "<div class='result ok'>Mês <span class='month'>$meses[$mes]</span></div>";
            } else {
                echo "<div class='result error'>Número inválido! Digite de 1 a 12.</div>";
            }
        }
        ?>
    </div>
</body>
</html>
