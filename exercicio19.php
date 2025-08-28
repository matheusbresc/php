<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 19 - Matriz Diagonal</title>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            max-width: 900px; 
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
        input[type="submit"] {
            background: #667eea;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
            margin: 20px auto;
            display: block;
        }
        input[type="submit"]:hover {
            background: #5a67d8;
        }
        .matrix {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 5px;
            max-width: 300px;
            margin: 20px auto;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            border: 2px solid #667eea;
        }
        .matrix-cell {
            background: white;
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
            font-weight: bold;
            border-radius: 5px;
        }
        .diagonal {
            background: #667eea !important;
            color: white;
        }
        .diagonal-result {
            background: #e8f5e8;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            border-left: 4px solid #4caf50;
            text-align: center;
        }
        .diagonal-numbers {
            font-size: 1.2em;
            font-weight: bold;
            color: #667eea;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <h1>Exercício 19: Matriz Diagonal</h1>
    <div class="container">
        <p><strong>Objetivo:</strong> Criar um algoritmo com uma matriz 5x5 e escrever os elementos da diagonal principal.</p>
        
        <form method="POST">
            <input type="submit" name="gerar" value="Gerar Matriz e Mostrar Diagonal">
        </form>

        <?php
        if ($_POST && isset($_POST['gerar'])) {
            $matriz = array();
            $contador = 1;

            // Preenche a matriz 5x5
            for ($i = 0; $i < 5; $i++) {
                for ($j = 0; $j < 5; $j++) {
                    $matriz[$i][$j] = $contador++;
                }
            }

            echo "<h3>Matriz 5x5:</h3>";
            echo "<div class='matrix'>";
            
            for ($i = 0; $i < 5; $i++) {
                for ($j = 0; $j < 5; $j++) {
                    $isDiagonal = ($i == $j);
                    $class = $isDiagonal ? 'matrix-cell diagonal' : 'matrix-cell';
                    echo "<div class='$class'>{$matriz[$i][$j]}</div>";
                }
            }
            echo "</div>";

            // Exibe a diagonal principal
            echo "<div class='diagonal-result'>";
            echo "<h3>Diagonal Principal:</h3>";
            echo "<div class='diagonal-numbers'>";
            $diagonal = array();
            for ($i = 0; $i < 5; $i++) {
                $diagonal[] = $matriz[$i][$i];
            }
            echo implode(" - ", $diagonal);
            echo "</div>";
            echo "<p>Posições: [0,0], [1,1], [2,2], [3,3], [4,4]</p>";
            echo "</div>";
        }
        ?>
        
        <a href="funcoes.php" class="back-link">← Voltar para a lista</a>
    </div>
</body>
</html>