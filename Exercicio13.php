<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 13 - Contagem no Intervalo</title>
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
        textarea {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            box-sizing: border-box;
            min-height: 100px;
            font-family: monospace;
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
        .result {
            background: #e8f5e8;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            border-left: 4px solid #4caf50;
        }
        .numbers-display {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 15px 0;
            justify-content: center;
        }
        .number-item {
            padding: 8px 12px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 1.1em;
        }
        .in-range {
            background: #4caf50;
            color: white;
        }
        .out-range {
            background: #f44336;
            color: white;
        }
        .zero {
            background: #ff9800;
            color: white;
        }
        .count-display {
            text-align: center;
            font-size: 1.5em;
            font-weight: bold;
            color: #667eea;
            margin: 20px 0;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <h1>Exercício 13: Contagem no Intervalo</h1>
    <div class="container">
        <p><strong>Objetivo:</strong> Ler vários números e informar quantos números entre 100 e 200 foram digitados. Se o valor 0 for lido, encerrar a execução.</p>
        
        <form method="POST">
            <div class="form-group">
                <label for="numeros">Digite os números separados por vírgula (digite 0 para parar):</label>
                <textarea id="numeros" name="numeros" placeholder="Exemplo: 105, 150, 80, 200, 180, 0" required></textarea>
            </div>
            <input type="submit" value="Contar Números no Intervalo">
        </form>

        <?php
        if ($_POST && isset($_POST['numeros'])) {
            $input = $_POST['numeros'];
            $numeros_str = explode(',', $input);
            $numeros = array_map('trim', $numeros_str);
            $numeros = array_map('intval', $numeros);
            
            $contador = 0;
            $processados = [];
            $parou_no_zero = false;

            echo "<div class='result'>";
            echo "<h3>Números processados:</h3>";
            echo "<div class='numbers-display'>";
            
            foreach ($numeros as $num) {
                if ($num == 0) {
                    echo "<div class='number-item zero'>$num (PARAR)</div>";
                    $parou_no_zero = true;
                    break;
                }
                
                $processados[] = $num;
                
                if ($num >= 100 && $num <= 200) {
                    echo "<div class='number-item in-range'>$num</div>";
                    $contador++;
                } else {
                    echo "<div class='number-item out-range'>$num</div>";
                }
            }
            
            echo "</div>";
            
            echo "<div class='count-display'>";
            echo "Números entre 100 e 200: $contador";
            echo "</div>";
            
            if ($parou_no_zero) {
                echo "<p><strong>Execução encerrada:</strong> Valor 0 encontrado.</p>";
            }
            
            echo "<p><strong>Total de números processados:</strong> " . count($processados) . "</p>";
            echo "</div>";
        }
        ?>
        
        <a href="funcoes.php" class="back-link">← Voltar para a lista</a>
    </div>
</body>
</html>