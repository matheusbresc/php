<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 17 - Análise de Array</title>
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
        input[type="text"] {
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
        .array-display {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(60px, 1fr));
            gap: 10px;
            margin: 20px 0;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            border: 2px solid #667eea;
        }
        .array-item {
            padding: 12px;
            text-align: center;
            border-radius: 8px;
            font-weight: bold;
            font-size: 1.1em;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .par {
            background: linear-gradient(135deg, #4caf50, #45a049);
            color: white;
        }
        .impar {
            background: linear-gradient(135deg, #ff9800, #f57c00);
            color: white;
        }
        .highlight-maior {
            border: 3px solid #f44336;
            box-shadow: 0 0 10px rgba(244, 67, 54, 0.5);
        }
        .highlight-menor {
            border: 3px solid #2196f3;
            box-shadow: 0 0 10px rgba(33, 150, 243, 0.5);
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }
        .stat-card {
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            color: white;
            font-weight: bold;
        }
        .stat-maior {
            background: linear-gradient(135deg, #f44336, #d32f2f);
        }
        .stat-menor {
            background: linear-gradient(135deg, #2196f3, #1976d2);
        }
        .stat-pares {
            background: linear-gradient(135deg, #4caf50, #388e3c);
        }
        .stat-media {
            background: linear-gradient(135deg, #9c27b0, #7b1fa2);
        }
        .input-help {
            font-size: 0.9em;
            color: #666;
            margin-top: 5px;
        }
        .legend {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 15px 0;
            flex-wrap: wrap;
        }
        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9em;
        }
        .legend-color {
            width: 20px;
            height: 20px;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <h1>Exercício 17: Análise de Array</h1>
    <div class="container">
        <p><strong>Objetivo:</strong> Criar um algoritmo que analise um array de números e calcule: maior valor, menor valor, percentual de números pares e média dos elementos.</p>
        
        <form method="POST">
            <label for="numeros"><strong>Digite os números separados por vírgula:</strong></label>
            <input type="text" id="numeros" name="numeros" 
                   value="<?php echo isset($_POST['numeros']) ? htmlspecialchars($_POST['numeros']) : '15, 8, 22, 5, 19, 12, 7, 3, 25, 10, 14, 9, 18, 6, 21, 4, 17, 11, 20, 2'; ?>" 
                   placeholder="Ex: 15, 8, 22, 5, 19, 12">
            <div class="input-help">Exemplo: 15, 8, 22, 5, 19, 12, 7, 3, 25, 10</div>
            
            
            <input type="submit" value="Analisar Array">
        </form>

        <?php
        if ($_POST && isset($_POST['numeros'])) {
            $input = trim($_POST['numeros']);
            
            if (!empty($input)) {
                // Converte a string em array de números
                $numeros_str = explode(',', $input);
                $vetor = [];
                $invalidos = [];
                
                foreach ($numeros_str as $num_str) {
                    $num = trim($num_str);
                    if (is_numeric($num)) {
                        $vetor[] = (float)$num;
                    } else if (!empty($num)) {
                        $invalidos[] = $num;
                    }
                }
                
                if (!empty($invalidos)) {
                    echo "<div style='background: #ffebee; border-left: 4px solid #f44336; padding: 10px; margin: 10px 0; border-radius: 5px;'>";
                    echo "<strong>Valores inválidos ignorados:</strong> " . implode(', ', $invalidos);
                    echo "</div>";
                }
                
                if (!empty($vetor) && count($vetor) > 0) {
                    // Cálculos
                    $maior = max($vetor);
                    $menor = min($vetor);
                    $pares = 0;
                    $soma = array_sum($vetor);
                    $media = $soma / count($vetor);
                    
                    foreach ($vetor as $num) {
                        if ($num % 2 == 0) {
                            $pares++;
                        }
                    }
                    
                    $percentual_pares = ($pares / count($vetor)) * 100;
                    
                    echo "<div class='result'>";
                    echo "<h3>Análise do Array:</h3>";
                    
                    // Legenda
                    echo "<div class='legend'>";
                    echo "<div class='legend-item'>";
                    echo "<div class='legend-color par'></div>";
                    echo "<span>Números Pares</span>";
                    echo "</div>";
                    echo "<div class='legend-item'>";
                    echo "<div class='legend-color impar'></div>";
                    echo "<span>Números Ímpares</span>";
                    echo "</div>";
                    echo "<div class='legend-item'>";
                    echo "<div class='legend-color' style='background: #f44336; border: 3px solid #f44336;'></div>";
                    echo "<span>Maior Valor</span>";
                    echo "</div>";
                    echo "<div class='legend-item'>";
                    echo "<div class='legend-color' style='background: #2196f3; border: 3px solid #2196f3;'></div>";
                    echo "<span>Menor Valor</span>";
                    echo "</div>";
                    echo "</div>";
                    
                    // Exibição do array
                    echo "<div class='array-display'>";
                    foreach ($vetor as $num) {
                        $classe = ($num % 2 == 0) ? 'par' : 'impar';
                        $highlight = '';
                        
                        if ($num == $maior) {
                            $highlight .= ' highlight-maior';
                        }
                        if ($num == $menor) {
                            $highlight .= ' highlight-menor';
                        }
                        
                        echo "<div class='array-item $classe$highlight'>";
                        echo number_format($num, ($num == (int)$num) ? 0 : 2);
                        echo "</div>";
                    }
                    echo "</div>";
                    
                    // Estatísticas
                    echo "<div class='stats-grid'>";
                    
                    echo "<div class='stat-card stat-maior'>";
                    echo "<h4>MAIOR VALOR</h4>";
                    echo "<div style='font-size: 2.5em; margin: 10px 0;'>" . number_format($maior, ($maior == (int)$maior) ? 0 : 2) . "</div>";
                    echo "</div>";
                    
                    echo "<div class='stat-card stat-menor'>";
                    echo "<h4>MENOR VALOR</h4>";
                    echo "<div style='font-size: 2.5em; margin: 10px 0;'>" . number_format($menor, ($menor == (int)$menor) ? 0 : 2) . "</div>";
                    echo "</div>";
                    
                    echo "<div class='stat-card stat-pares'>";
                    echo "<h4>NÚMEROS PARES</h4>";
                    echo "<div style='font-size: 2.5em; margin: 10px 0;'>" . number_format($percentual_pares, 1) . "%</div>";
                    echo "<div style='font-size: 0.9em;'>($pares de " . count($vetor) . " números)</div>";
                    echo "</div>";
                    
                    echo "<div class='stat-card stat-media'>";
                    echo "<h4>MÉDIA</h4>";
                    echo "<div style='font-size: 2.5em; margin: 10px 0;'>" . number_format($media, 2) . "</div>";
                    echo "</div>";
                    
                    echo "</div>";
                    
                    // Informações detalhadas
                    echo "<p><strong>Informações detalhadas:</strong></p>";
                    echo "<p>• Total de elementos: " . count($vetor) . "</p>";
                    echo "<p>• Soma de todos os elementos: " . number_format($soma, 2) . "</p>";
                    echo "<p>• Números pares: $pares</p>";
                    echo "<p>• Números ímpares: " . (count($vetor) - $pares) . "</p>";
                    echo "<p>• Amplitude (maior - menor): " . number_format($maior - $menor, 2) . "</p>";
                    
                    // Números pares e ímpares separados
                    $pares_array = [];
                    $impares_array = [];
                    
                    foreach ($vetor as $num) {
                        if ($num % 2 == 0) {
                            $pares_array[] = $num;
                        } else {
                            $impares_array[] = $num;
                        }
                    }
                    
                    if (!empty($pares_array)) {
                        echo "<p>• Números pares encontrados: " . implode(', ', array_map(function($n) { return number_format($n, ($n == (int)$n) ? 0 : 2); }, $pares_array)) . "</p>";
                    }
                    
                    if (!empty($impares_array)) {
                        echo "<p>• Números ímpares encontrados: " . implode(', ', array_map(function($n) { return number_format($n, ($n == (int)$n) ? 0 : 2); }, $impares_array)) . "</p>";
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