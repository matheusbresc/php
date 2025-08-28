<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 12 - Padrão de Palavras</title>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            max-width: 800px; 
            margin: 0 auto; 
            padding: 20px; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .container { 
            background: rgba(255,255,255,0.95); 
            padding: 30px; 
            border-radius: 15px; 
            margin-top: 20px; 
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
        }
        .back-link { 
            display: inline-block; 
            margin-top: 20px; 
            color: #667eea; 
            text-decoration: none; 
            font-weight: bold;
            padding: 10px 20px;
            border: 2px solid #667eea;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        .back-link:hover { 
            background: #667eea;
            color: white;
        }
        h1 {
            color: white;
            text-align: center;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            background: #667eea;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        input[type="submit"]:hover {
            background: #5a67d8;
        }
        .pattern {
            background: #f8f9fa;
            border: 2px solid #667eea;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
            font-family: 'Courier New', monospace;
            text-align: center;
        }
        .pattern-line {
            margin: 10px 0;
            font-size: 1.2em;
            font-weight: bold;
            color: #667eea;
        }
    </style>
</head>
<body>
    <h1>Exercício 12: Padrão de Palavras</h1>
    <div class="container">
        <p><strong>Objetivo:</strong> Entre com uma palavra e imprima conforme o exemplo:<br>
        Palavra: SONHO<br>
        SONHO<br>
        SONHO SONHO<br>
        SONHO SONHO SONHO<br>
        SONHO SONHO SONHO SONHO</p>
        
        <form method="POST">
            <div class="form-group">
                <label for="palavra">Digite uma palavra:</label>
                <input type="text" id="palavra" name="palavra" required>
            </div>
            <div class="form-group">
                <label for="linhas">Número de linhas (padrão: 4):</label>
                <input type="number" id="linhas" name="linhas" min="1" max="10" value="4">
            </div>
            <input type="submit" value="Gerar Padrão">
        </form>

        <?php
        if ($_POST) {
            $palavra = strtoupper(htmlspecialchars($_POST['palavra']));
            $linhas = isset($_POST['linhas']) ? (int)$_POST['linhas'] : 4;
            
            echo "<div class='pattern'>";
            echo "<h3>Padrão gerado:</h3>";
            
            for ($i = 1; $i <= $linhas; $i++) {
                echo "<div class='pattern-line'>";
                for ($j = 1; $j <= $i; $j++) {
                    echo $palavra;
                    if ($j < $i) echo " ";
                }
                echo "</div>";
            }
            echo "</div>";
        }
        ?>
        
        <a href="funcoes.php" class="back-link">← Voltar para a lista</a>
    </div>
</body>
</html>