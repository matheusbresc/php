<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercícios de PHP</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            line-height: 1.6;
            background: linear-gradient(135deg,rgb(27, 60, 209) 0%,rgb(36, 174, 209) 100%);
            min-height: 100vh;
        }
        h1 {
            color: white;
            text-align: center;
            margin-bottom: 30px;
            font-size: 2.5em;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        .exercise-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            grid-template-rows: repeat(4, 1fr);
            gap: 20px;
            margin-top: 30px;
            padding: 20px;
            background: rgba(255,255,255,0.1);
            border-radius: 15px;
            backdrop-filter: blur(10px);
        }
        .exercise {
            background: linear-gradient(145deg, #ffffff, #f0f0f0);
            border: none;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            min-height: 120px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .exercise:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            background: linear-gradient(145deg, #f8f9fa, #e9ecef);
        }
        .exercise-number {
            font-size: 1.8em;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 8px;
        }
        .exercise-title {
            font-size: 0.9em;
            color: #555;
            margin-bottom: 10px;
            font-weight: 500;
        }
        a {
            text-decoration: none;
            color: inherit;
            display: block;
            width: 100%;
            height: 100%;
        }
        .exercise a:hover {
            color: inherit;
        }
        @media (max-width: 768px) {
            .exercise-grid {
                grid-template-columns: repeat(2, 1fr);
                grid-template-rows: repeat(10, 1fr);
            }
        }
        @media (max-width: 480px) {
            .exercise-grid {
                grid-template-columns: 1fr;
                grid-template-rows: repeat(20, 1fr);
            }
        }
    </style>
</head>
<body>
    <h1>Exercícios de PHP</h1>
    <div class="exercise-grid">
        <?php
        // Array com os títulos dos exercícios
        $exercises = [
            1 => "Adição com condicional",
            2 => "Verificação de divisibilidade",
            3 => "Verificação de aceitação",
            4 => "Ordenação decrescente",
            5 => "Classificação de triângulo",
            6 => "Mês do ano",
            7 => "Sistema de biblioteca",
            8 => "Sequência e produto",
            9 => "Repetição de palavra",
            10 => "Soma e contagem",
            11 => "Tabuada",
            12 => "Padrão de palavras",
            13 => "Contagem no intervalo",
            14 => "Crescimento",
            15 => "Decaimento radioativo",
            16 => "Números pares e ímpares",
            17 => "Análise de vetor",
            18 => "Elementos não comuns",
            19 => "Matriz diagonal",
            20 => "Operações com matriz"
        ];

        // Gerar links para os exercícios em grid 4x5
        foreach ($exercises as $number => $title) {
            $filename = "Exercicio" . $number . ".php";
            echo "<div class='exercise'>";
            echo "<a href='$filename'>";
            echo "<div class='exercise-number'>$number</div>";
            echo "<div class='exercise-title'>$title</div>";
            echo "</a>";
            echo "</div>";
        }
        ?>
    </div>
</body>
</html>