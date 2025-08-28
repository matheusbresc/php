<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 14 - Crescimento</title>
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
        .growth-chart {
            margin: 20px 0;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            border: 2px solid #667eea;
        }
        .year-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px;
            margin: 5px 0;
            border-radius: 5px;
            font-family: monospace;
        }
        .year-row:nth-child(even) {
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
        .person {
            display: inline-block;
            margin: 0 10px;
            padding: 5px 10px;
            border-radius: 15px;
            font-weight: bold;
        }
        .chico {
            background: #2196f3;
            color: white;
        }
        .juca {
            background: #4caf50;
            color: white;
        }
    </style>
</head>
<body>
    <h1>Exercício 14: Crescimento</h1>
    <div class="container">
        <p><strong>Objetivo:</strong> Chico tem 1,50m e cresce 2 centímetros por ano, enquanto Juca tem 1,10m e cresce 3 centímetros por ano. Calcular quantos anos serão necessários para que Juca seja maior que Chico.</p>
        
        <form method="POST">
            <input type="submit" name="calcular" value="Calcular Crescimento">
        </form>

        <?php
        if ($_POST && isset($_POST['calcular'])) {
            $altura_chico = 150; // em cm
            $altura_juca = 110;   // em cm
            $anos = 0;

            echo "<div class='result'>";
            echo "<h3>Simulação do Crescimento:</h3>";
            echo "<div class='growth-chart'>";
            
            // Mostra a situação inicial
            echo "<div class='year-row'>";
            echo "<strong>Ano $anos:</strong>";
            echo "<span class='person chico'>Chico: {$altura_chico}cm</span>";
            echo "<span class='person juca'>Juca: {$altura_juca}cm</span>";
            echo "</div>";

            while ($altura_juca <= $altura_chico) {
                $altura_chico += 2; // cresce 2cm por ano
                $altura_juca += 3;  // cresce 3cm por ano
                $anos++;
                
                echo "<div class='year-row'>";
                echo "<strong>Ano $anos:</strong>";
                echo "<span class='person chico'>Chico: {$altura_chico}cm</span>";
                echo "<span class='person juca'>Juca: {$altura_juca}cm</span>";
                
                if ($altura_juca > $altura_chico) {
                    echo "<span style='color: #4caf50; font-weight: bold;'>🎉 Juca ultrapassou!</span>";
                }
                echo "</div>";
                
                // Limitar a exibição para evitar loops infinitos na tela
                if ($anos > 50) {
                    echo "<div class='year-row'><em>... (continuando cálculo)</em></div>";
                    break;
                }
            }
            
            // Se passou de 50 anos, continuar o cálculo sem mostrar
            while ($altura_juca <= $altura_chico && $anos <= 1000) {
                $altura_chico += 2;
                $altura_juca += 3;
                $anos++;
            }
            
            echo "</div>";
            
            echo "<div class='final-result'>";
            echo "Serão necessários $anos anos para Juca ser maior que Chico";
            echo "</div>";
            
            echo "<p><strong>Situação final:</strong></p>";
            echo "<p>• Chico terá: {$altura_chico}cm (" . ($altura_chico/100) . "m)</p>";
            echo "<p>• Juca terá: {$altura_juca}cm (" . ($altura_juca/100) . "m)</p>";
            echo "<p>• Diferença: " . ($altura_juca - $altura_chico) . "cm</p>";
            echo "</div>";
        }
        ?>
        
        <a href="funcoes.php" class="back-link">← Voltar para a lista</a>
    </div>
</body>
</html>