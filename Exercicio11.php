<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 11 - Tabuada</title>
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
        input[type="number"] {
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
        .tabuada {
            background: #f8f9fa;
            border: 2px solid #667eea;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
            font-family: 'Courier New', monospace;
        }
        .tabuada-header {
            text-align: center;
            font-size: 1.5em;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 15px;
        }
        .tabuada-line {
            margin: 8px 0;
            padding: 5px;
            background: white;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .tabuada-line:nth-child(even) {
            background: #e9ecef;
        }
    </style>
</head>
<body>
    <h1>Exercício 11: Tabuada</h1>
    <div class="container">
        <p><strong>Objetivo:</strong> Criar um algoritmo que imprima a tabuada de um número.</p>
        
        <form method="POST">
            <div class="form-group">
                <label for="numero">Digite um número para ver sua tabuada:</label>
                <input type="number" id="numero" name="numero" min="1" max="100" required>
            </div>
            <input type="submit" value="Gerar Tabuada">
        </form>

        <?php
        if ($_POST) {
            $numero = (int)$_POST['numero'];
            
            echo "<div class='tabuada'>";
            echo "<div class='tabuada-header'>Tabuada do $numero</div>";
            
            for ($i = 1; $i <= 10; $i++) {
                $resultado = $numero * $i;
                echo "<div class='tabuada-line'>";
                echo "<span>$numero × $i</span>";
                echo "<span><strong>$resultado</strong></span>";
                echo "</div>";
            }
            echo "</div>";
        }
        ?>
        
        <a href="funcoes.php" class="back-link">← Voltar para a lista</a>
    </div>
</body>
</html>