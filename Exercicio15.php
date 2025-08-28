<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 15 - Decaimento Radioativo</title>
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
        .result {
            background: #e8f5e8;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            border-left: 4px solid #4caf50;
        }
        .decay-chart {
            margin: 20px 0;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            border: 2px solid #667eea;
            max-height: 400px;
            overflow-y: auto;
        }
        .time-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px;
            margin: 5px 0;
            border-radius: 5px;
            font-family: monospace;
        }
        .time-row:nth-child(even) {
            background: #e9ecef;
        }
        .final-result {
            text-align: center;
            font-size: 1.5em;
            font-weight: bold;
            color: #667eea;
            margin: 20px 0;
            padding: 15px;
            background: #fff3e0;
            border-radius: 10px;
        }
        .mass-bar {
            display: inline-block;
            height: 20px;
            background: #ff9800;
            border-radius: 10px;
            margin-left: 10px;
            transition: width 0.3s ease;
        }
        .warning {
            background: #ffebee;
            border-left: 4px solid #f44336;
            color: #c62828;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <h1>Exercício 15: Decaimento Radioativo</h1>
    <div class="container">
        <p><strong>Objetivo:</strong> Na usina de Angra dos Reis, os técnicos analisam a perda de massa de um material radioativo. Sabendo-se que este perde 25% de sua massa a cada 30 segundos, criar um algoritmo que imprima o tempo necessário para que a massa seja menor que 0.10g.</p>
        
        <form method="POST">
            <input type="submit" name="simular" value="Simular Decaimento Radioativo">
        </form>

        <?php
        if ($_POST && isset($_POST['simular'])) {
            $massa_inicial = 1.0; // massa inicial em gramas (conforme especificação)
            $massa = $massa_inicial;
            $tempo = 0; // em segundos

            echo "<div class='result'>";
            echo "<h3>Simulação do Decaimento Radioativo:</h3>";
            echo "<div class='decay-chart'>";
            
            // Mostra a situação inicial
            echo "<div class='time-row'>";
            echo "<strong>Tempo: {$tempo}s (0min)</strong>";
            echo "<span>Massa: " . number_format($massa, 3) . "g</span>";
            $width = ($massa / $massa_inicial) * 200;
            echo "<div class='mass-bar' style='width: {$width}px;'></div>";
            echo "</div>";

            $contador = 0;
            while ($massa >= 0.10) {
                $massa *= 0.75; // perde 25% da massa
                $tempo += 30;   // a cada 30 segundos
                $contador++;
                
                echo "<div class='time-row'>";
                echo "<strong>Tempo: {$tempo}s (" . ($tempo/60) . "min)</strong>";
                echo "<span>Massa: " . number_format($massa, 3) . "g</span>";
                $width = ($massa / $massa_inicial) * 200;
                echo "<div class='mass-bar' style='width: {$width}px;'></div>";
                echo "</div>";
                
                // Limitar a exibição para evitar muitas linhas
                if ($contador > 20) {
                    echo "<div class='time-row'><em>... (continuando cálculo)</em></div>";
                    break;
                }
            }
            
            // Se passou de 20 iterações, continuar o cálculo sem mostrar
            while ($massa >= 0.10 && $contador <= 1000) {
                $massa *= 0.75;
                $tempo += 30;
                $contador++;
            }
            
            echo "</div>";
            
            echo "<div class='final-result'>";
            echo "Tempo necessário: " . ($tempo / 60) . " minutos";
            echo "<br><small>(" . $tempo . " segundos)</small>";
            echo "</div>";
            
            echo "<p><strong>Resultado final:</strong></p>";
            echo "<p>• Massa inicial: {$massa_inicial}g</p>";
            echo "<p>• Massa final: " . number_format($massa, 6) . "g</p>";
            echo "<p>• Tempo total: " . ($tempo / 60) . " minutos</p>";
            echo "<p>• Número de períodos de 30s: " . ($tempo / 30) . "</p>";
            echo "<p>• Percentual restante: " . number_format(($massa / $massa_inicial) * 100, 4) . "%</p>";
            
            if ($contador > 1000) {
                echo "<div class='warning'>";
                echo "<strong>Aviso:</strong> Cálculo interrompido após 1000 iterações para evitar loop infinito.";
                echo "</div>";
            }
            
            echo "</div>";
        }
        ?>
        
        <a href="funcoes.php" class="back-link">← Voltar para a lista</a>
    </div>
</body>
</html>