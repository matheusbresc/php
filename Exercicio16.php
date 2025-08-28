<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 16 - Números Pares e Ímpares</title>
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
        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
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
            margin: 20px auto;
            display: block;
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
        .numbers-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        .number-card {
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            font-weight: bold;
            font-size: 1.2em;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .par {
            background: linear-gradient(135deg, #4caf50, #45a049);
            color: white;
        }
        .impar {
            background: linear-gradient(135deg, #ff9800, #f57c00);
            color: white;
        }
        .summary {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin: 20px 0;
        }
        .summary-card {
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            font-weight: bold;
        }
        .pares-summary {
            background: linear-gradient(135deg, #4caf50, #45a049);
            color: white;
        }
        .impares-summary {
            background: linear-gradient(135deg, #ff9800, #f57c00);
            color: white;
        }
        .input-help {
            font-size: 0.9em;
            color: #666;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <h1>Exercício 16: Números Pares e Ímpares</h1>
    <div class="container">
        <p><strong>Objetivo:</strong> Criar um algoritmo que leia uma lista de números e identifique quais são pares e quais são ímpares, exibindo o resultado de forma organizada.</p>
        
        <form method="POST">
            <label for="numeros"><strong>Digite os números separados por vírgula:</strong></label>
            <input type="text" id="numeros" name="numeros" 
                   value="<?php echo isset($_POST['numeros']) ? htmlspecialchars($_POST['numeros']) : '4, 7, 12, 5, 8, 11, 6, 9, 14, 3, 10, 13, 2, 15, 1'; ?>" 
                   placeholder="Ex: 4, 7, 12, 5, 8">
            <div class="input-help">Exemplo: 4, 7, 12, 5, 8, 11, 6, 9, 14, 3</div>
            
            
            <input type="submit" value="Analisar Números">
        </form>

        <?php
        if ($_POST && isset($_POST['numeros'])) {
            $input = trim($_POST['numeros']);
            
            if (!empty($input)) {
                // Converte a string em array de números
                $numeros_str = explode(',', $input);
                $numeros = [];
                $invalidos = [];
                
                foreach ($numeros_str as $num_str) {
                    $num = trim($num_str);
                    if (is_numeric($num)) {
                        $numeros[] = (int)$num;
                    } else if (!empty($num)) {
                        $invalidos[] = $num;
                    }
                }
                
                if (!empty($invalidos)) {
                    echo "<div style='background: #ffebee; border-left: 4px solid #f44336; padding: 10px; margin: 10px 0; border-radius: 5px;'>";
                    echo "<strong>Valores inválidos ignorados:</strong> " . implode(', ', $invalidos);
                    echo "</div>";
                }
                
                if (!empty($numeros)) {
                    echo "<div class='result'>";
                    echo "<h3>Análise dos Números:</h3>";
                    
                    $pares = [];
                    $impares = [];
                    
                    echo "<div class='numbers-grid'>";
                    foreach ($numeros as $num) {
                        $tipo = ($num % 2 == 0) ? 'par' : 'impar';
                        $classe = ($num % 2 == 0) ? 'par' : 'impar';
                        
                        if ($num % 2 == 0) {
                            $pares[] = $num;
                        } else {
                            $impares[] = $num;
                        }
                        
                        echo "<div class='number-card $classe'>";
                        echo "<div style='font-size: 1.5em;'>$num</div>";
                        echo "<div style='font-size: 0.9em; margin-top: 5px;'>" . strtoupper($tipo) . "</div>";
                        echo "</div>";
                    }
                    echo "</div>";
                    
                    echo "<div class='summary'>";
                    echo "<div class='summary-card pares-summary'>";
                    echo "<h4>NÚMEROS PARES</h4>";
                    echo "<div style='font-size: 2em; margin: 10px 0;'>" . count($pares) . "</div>";
                    if (!empty($pares)) {
                        echo "<div>Números: " . implode(', ', $pares) . "</div>";
                    }
                    echo "</div>";
                    
                    echo "<div class='summary-card impares-summary'>";
                    echo "<h4>NÚMEROS ÍMPARES</h4>";
                    echo "<div style='font-size: 2em; margin: 10px 0;'>" . count($impares) . "</div>";
                    if (!empty($impares)) {
                        echo "<div>Números: " . implode(', ', $impares) . "</div>";
                    }
                    echo "</div>";
                    echo "</div>";
                    
                    echo "<p><strong>Estatísticas:</strong></p>";
                    echo "<p>• Total de números analisados: " . count($numeros) . "</p>";
                    echo "<p>• Números pares: " . count($pares) . " (" . number_format((count($pares)/count($numeros))*100, 1) . "%)</p>";
                    echo "<p>• Números ímpares: " . count($impares) . " (" . number_format((count($impares)/count($numeros))*100, 1) . "%)</p>";
                    
                    if (!empty($numeros)) {
                        $maior = max($numeros);
                        $menor = min($numeros);
                        echo "<p>• Maior número: $maior (" . (($maior % 2 == 0) ? "par" : "ímpar") . ")</p>";
                        echo "<p>• Menor número: $menor (" . (($menor % 2 == 0) ? "par" : "ímpar") . ")</p>";
                    }
                    
                    echo "</div>";
                } else {
                    echo "<div style='background: #ffebee; border-left: 4px solid #f44336; padding: 15px; margin: 10px 0; border-radius: 5px;'>";
                    echo "<strong>Erro:</strong> Nenhum número válido foi encontrado. Por favor, digite números separados por vírgula.";
                    echo "</div>";
                }
            } else {
                echo "<div style='background: #ffebee; border-left: 4px solid #f44336; padding: 15px; margin: 10px 0; border-radius: 5px;'>";
                echo "<strong>Erro:</strong> Por favor, digite alguns números para analisar.";
                echo "</div>";
            }
        }
        ?>
        
        <a href="funcoes.php" class="back-link">← Voltar para a lista</a>
    </div>
</body>
</html>