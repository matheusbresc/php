<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 20 - Operações com Matriz</title>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            max-width: 1000px; 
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
        .matrices-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 20px;
        }
        .matrix-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            border: 2px solid #667eea;
        }
        .matrix-title {
            text-align: center;
            font-size: 1.2em;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 15px;
        }
        .matrix {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 3px;
            max-width: 250px;
            margin: 0 auto;
        }
        .matrix-cell {
            background: white;
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
            font-weight: bold;
            border-radius: 3px;
            min-height: 20px;
        }
        .even {
            background: #e3f2fd !important;
            color: #1976d2;
        }
        .odd {
            background: #fff3e0 !important;
            color: #f57c00;
        }
        .empty {
            background: #f5f5f5 !important;
            color: transparent;
        }
    </style>
</head>
<body>
    <h1>Exercício 20: Operações com Matriz</h1>
    <div class="container">
        <p><strong>Objetivo:</strong> Criar um algoritmo com uma matriz 5x5 e imprimir: toda a matriz, a matriz gerada só com números ímpares e outra só com números pares.</p>
        
        <form method="POST">
            <input type="submit" name="gerar" value="Gerar Matriz e Operações">
        </form>

        <?php
        if ($_POST && isset($_POST['gerar'])) {
            // Gera matriz 5x5 com números aleatórios
            $matriz = array();
            $contador = 1;
            for ($i = 0; $i < 5; $i++) {
                for ($j = 0; $j < 5; $j++) {
                    $matriz[$i][$j] = $contador++;
                }
            }

            echo "<div class='matrices-container'>";
            
            // Matriz completa
            echo "<div class='matrix-section'>";
            echo "<div class='matrix-title'>Matriz Completa</div>";
            echo "<div class='matrix'>";
            for ($i = 0; $i < 5; $i++) {
                for ($j = 0; $j < 5; $j++) {
                    $class = ($matriz[$i][$j] % 2 == 0) ? 'matrix-cell even' : 'matrix-cell odd';
                    echo "<div class='$class'>{$matriz[$i][$j]}</div>";
                }
            }
            echo "</div>";
            echo "</div>";

            // Matriz só com ímpares
            echo "<div class='matrix-section'>";
            echo "<div class='matrix-title'>Apenas Números Ímpares</div>";
            echo "<div class='matrix'>";
            for ($i = 0; $i < 5; $i++) {
                for ($j = 0; $j < 5; $j++) {
                    if ($matriz[$i][$j] % 2 != 0) {
                        echo "<div class='matrix-cell odd'>{$matriz[$i][$j]}</div>";
                    } else {
                        echo "<div class='matrix-cell empty'>-</div>";
                    }
                }
            }
            echo "</div>";
            echo "</div>";

            // Matriz só com pares
            echo "<div class='matrix-section'>";
            echo "<div class='matrix-title'>Apenas Números Pares</div>";
            echo "<div class='matrix'>";
            for ($i = 0; $i < 5; $i++) {
                for ($j = 0; $j < 5; $j++) {
                    if ($matriz[$i][$j] % 2 == 0) {
                        echo "<div class='matrix-cell even'>{$matriz[$i][$j]}</div>";
                    } else {
                        echo "<div class='matrix-cell empty'>-</div>";
                    }
                }
            }
            echo "</div>";
            echo "</div>";

            echo "</div>";

            // Estatísticas
            $pares = 0;
            $impares = 0;
            for ($i = 0; $i < 5; $i++) {
                for ($j = 0; $j < 5; $j++) {
                    if ($matriz[$i][$j] % 2 == 0) {
                        $pares++;
                    } else {
                        $impares++;
                    }
                }
            }
            
            echo "<div style='text-align: center; margin-top: 20px; padding: 15px; background: #e8f5e8; border-radius: 8px;'>";
            echo "<p><strong>Estatísticas:</strong></p>";
            echo "<p>Números pares: $pares | Números ímpares: $impares</p>";
            echo "</div>";
        }
        ?>
        
        <a href="funcoes.php" class="back-link">← Voltar para a lista</a>
    </div>
</body>
</html>