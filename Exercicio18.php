<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 18 - Elementos Não Comuns</title>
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
        .arrays-display {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin: 20px 0;
        }
        .array-section {
            padding: 20px;
            border-radius: 10px;
            border: 2px solid #667eea;
        }
        .array1 {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
        }
        .array2 {
            background: linear-gradient(135deg, #f3e5f5, #e1bee7);
        }
        .array-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(50px, 1fr));
            gap: 8px;
            margin: 15px 0;
        }
        .array-item {
            padding: 10px;
            text-align: center;
            border-radius: 8px;
            font-weight: bold;
            font-size: 1.1em;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .comum {
            background: linear-gradient(135deg, #4caf50, #45a049);
            color: white;
        }
        .nao-comum {
            background: linear-gradient(135deg, #ff9800, #f57c00);
            color: white;
        }
        .results-section {
            margin: 30px 0;
        }
        .result-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin: 20px 0;
        }
        .result-card {
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            color: white;
            font-weight: bold;
        }
        .comuns-card {
            background: linear-gradient(135deg, #4caf50, #388e3c);
        }
        .nao-comuns-card {
            background: linear-gradient(135deg, #ff9800, #f57c00);
        }
        .stats-card {
            background: linear-gradient(135deg, #2196f3, #1976d2);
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
        .input-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin: 20px 0;
        }
        @media (max-width: 768px) {
            .arrays-display, .input-section {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <h1>Exercício 18: Elementos Não Comuns</h1>
    <div class="container">
        <p><strong>Objetivo:</strong> Criar um algoritmo que compare dois arrays e identifique os elementos que não são comuns entre eles (elementos que existem em apenas um dos arrays).</p>
        
        <form method="POST">
            <div class="input-section">
                <div>
                    <label for="array1"><strong>Array 1 (números separados por vírgula):</strong></label>
                    <input type="text" id="array1" name="array1" 
                           value="<?php echo isset($_POST['array1']) ? htmlspecialchars($_POST['array1']) : '1, 3, 5, 7, 9, 11, 13, 15, 17, 19'; ?>" 
                           placeholder="Ex: 1, 3, 5, 7, 9">
                    <div class="input-help">Primeiro conjunto de números</div>
                </div>
                <div>
                    <label for="array2"><strong>Array 2 (números separados por vírgula):</strong></label>
                    <input type="text" id="array2" name="array2" 
                           value="<?php echo isset($_POST['array2']) ? htmlspecialchars($_POST['array2']) : '2, 3, 6, 7, 10, 11, 14, 15, 18, 19'; ?>" 
                           placeholder="Ex: 2, 4, 6, 8, 10">
                    <div class="input-help">Segundo conjunto de números</div>
                </div>
            </div>
            
            
            <input type="submit" value="Comparar Arrays">
        </form>

        <?php
        if ($_POST && isset($_POST['array1']) && isset($_POST['array2'])) {
            $input1 = trim($_POST['array1']);
            $input2 = trim($_POST['array2']);
            
            if (!empty($input1) && !empty($input2)) {
                // Converte as strings em arrays de números
                $array1_str = explode(',', $input1);
                $array2_str = explode(',', $input2);
                $vetor1 = [];
                $vetor2 = [];
                $invalidos1 = [];
                $invalidos2 = [];
                
                foreach ($array1_str as $num_str) {
                    $num = trim($num_str);
                    if (is_numeric($num)) {
                        $vetor1[] = (int)$num;
                    } else if (!empty($num)) {
                        $invalidos1[] = $num;
                    }
                }
                
                foreach ($array2_str as $num_str) {
                    $num = trim($num_str);
                    if (is_numeric($num)) {
                        $vetor2[] = (int)$num;
                    } else if (!empty($num)) {
                        $invalidos2[] = $num;
                    }
                }
                
                if (!empty($invalidos1) || !empty($invalidos2)) {
                    echo "<div style='background: #ffebee; border-left: 4px solid #f44336; padding: 10px; margin: 10px 0; border-radius: 5px;'>";
                    if (!empty($invalidos1)) {
                        echo "<strong>Valores inválidos no Array 1:</strong> " . implode(', ', $invalidos1) . "<br>";
                    }
                    if (!empty($invalidos2)) {
                        echo "<strong>Valores inválidos no Array 2:</strong> " . implode(', ', $invalidos2);
                    }
                    echo "</div>";
                }
                
                if (!empty($vetor1) && !empty($vetor2)) {
                    // Remove duplicatas e ordena
                    $vetor1 = array_unique($vetor1);
                    $vetor2 = array_unique($vetor2);
                    sort($vetor1);
                    sort($vetor2);
                    
                    // Encontra elementos comuns e não comuns
                    $comuns = array_intersect($vetor1, $vetor2);
                    $nao_comuns_v1 = array_diff($vetor1, $vetor2);
                    $nao_comuns_v2 = array_diff($vetor2, $vetor1);
                    $nao_comuns = array_merge($nao_comuns_v1, $nao_comuns_v2);
                    sort($nao_comuns);
                    
                    echo "<div class='result'>";
                    echo "<h3>Comparação dos Arrays:</h3>";
                    
                    // Legenda
                    echo "<div class='legend'>";
                    echo "<div class='legend-item'>";
                    echo "<div class='legend-color comum'></div>";
                    echo "<span>Elementos Comuns</span>";
                    echo "</div>";
                    echo "<div class='legend-item'>";
                    echo "<div class='legend-color nao-comum'></div>";
                    echo "<span>Elementos Não Comuns</span>";
                    echo "</div>";
                    echo "</div>";
                    
                    // Exibição dos arrays
                    echo "<div class='arrays-display'>";
                    
                    // Array 1
                    echo "<div class='array-section array1'>";
                    echo "<h4>Array 1</h4>";
                    echo "<div class='array-grid'>";
                    foreach ($vetor1 as $num) {
                        $classe = in_array($num, $comuns) ? 'comum' : 'nao-comum';
                        echo "<div class='array-item $classe'>$num</div>";
                    }
                    echo "</div>";
                    echo "<p><small>Total: " . count($vetor1) . " elementos</small></p>";
                    echo "</div>";
                    
                    // Array 2
                    echo "<div class='array-section array2'>";
                    echo "<h4>Array 2</h4>";
                    echo "<div class='array-grid'>";
                    foreach ($vetor2 as $num) {
                        $classe = in_array($num, $comuns) ? 'comum' : 'nao-comum';
                        echo "<div class='array-item $classe'>$num</div>";
                    }
                    echo "</div>";
                    echo "<p><small>Total: " . count($vetor2) . " elementos</small></p>";
                    echo "</div>";
                    
                    echo "</div>";
                    
                    // Resultados
                    echo "<div class='results-section'>";
                    echo "<div class='result-grid'>";
                    
                    echo "<div class='result-card comuns-card'>";
                    echo "<h4>ELEMENTOS COMUNS</h4>";
                    echo "<div style='font-size: 2em; margin: 10px 0;'>" . count($comuns) . "</div>";
                    if (!empty($comuns)) {
                        echo "<div style='font-size: 0.9em;'>" . implode(', ', $comuns) . "</div>";
                    } else {
                        echo "<div style='font-size: 0.9em;'>Nenhum elemento comum</div>";
                    }
                    echo "</div>";
                    
                    echo "<div class='result-card nao-comuns-card'>";
                    echo "<h4>ELEMENTOS NÃO COMUNS</h4>";
                    echo "<div style='font-size: 2em; margin: 10px 0;'>" . count($nao_comuns) . "</div>";
                    if (!empty($nao_comuns)) {
                        echo "<div style='font-size: 0.9em;'>" . implode(', ', $nao_comuns) . "</div>";
                    } else {
                        echo "<div style='font-size: 0.9em;'>Todos os elementos são comuns</div>";
                    }
                    echo "</div>";
                    
                    echo "<div class='result-card stats-card'>";
                    echo "<h4>ESTATÍSTICAS</h4>";
                    echo "<div style='font-size: 1.2em; margin: 5px 0;'>Similaridade:</div>";
                    $total_elementos = count(array_unique(array_merge($vetor1, $vetor2)));
                    $similaridade = $total_elementos > 0 ? (count($comuns) / $total_elementos) * 100 : 0;
                    echo "<div style='font-size: 1.8em;'>" . number_format($similaridade, 1) . "%</div>";
                    echo "</div>";
                    
                    echo "</div>";
                    echo "</div>";
                    
                    // Informações detalhadas
                    echo "<p><strong>Análise detalhada:</strong></p>";
                    echo "<p>• Total de elementos únicos no Array 1: " . count($vetor1) . "</p>";
                    echo "<p>• Total de elementos únicos no Array 2: " . count($vetor2) . "</p>";
                    echo "<p>• Elementos comuns: " . count($comuns) . "</p>";
                    echo "<p>• Elementos exclusivos do Array 1: " . count($nao_comuns_v1) . "</p>";
                    echo "<p>• Elementos exclusivos do Array 2: " . count($nao_comuns_v2) . "</p>";
                    echo "<p>• Total de elementos não comuns: " . count($nao_comuns) . "</p>";
                    
                    if (!empty($nao_comuns_v1)) {
                        echo "<p>• Exclusivos do Array 1: " . implode(', ', $nao_comuns_v1) . "</p>";
                    }
                    if (!empty($nao_comuns_v2)) {
                        echo "<p>• Exclusivos do Array 2: " . implode(', ', $nao_comuns_v2) . "</p>";
                    }
                    
                    echo "</div>";
                } else {
                    echo "<div style='background: #ffebee; border-left: 4px solid #f44336; padding: 15px; margin: 10px 0; border-radius: 5px;'>";
                    echo "<strong>Erro:</strong> Pelo menos um dos arrays não contém números válidos.";
                    echo "</div>";
                }
            } else {
                echo "<div style='background: #ffebee; border-left: 4px solid #f44336; padding: 15px; margin: 10px 0; border-radius: 5px;'>";
                echo "<strong>Erro:</strong> Por favor, preencha ambos os arrays com números.";
                echo "</div>";
            }
        }
        ?>
        
        <a href="funcoes.php" class="back-link">← Voltar para a lista</a>
    </div>
</body>
</html>