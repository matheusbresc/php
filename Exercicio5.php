<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classificação de Triângulo</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            max-width: 600px; 
            margin: 0 auto; 
            padding: 20px; 
            background: #f0f0f0;
        }
        h1 { text-align: center; }
        .box { 
            background: #fff; 
            padding: 20px; 
            border-radius: 10px; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            margin-top: 20px;
        }
        label { display: block; margin: 10px 0 5px; }
        input[type="number"] {
            width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 5px;
        }
        input[type="submit"] {
            margin-top: 15px; background: #4a67e0; color: #fff;
            border: none; padding: 10px; width: 100%; border-radius: 5px;
            cursor: pointer;
        }
        input[type="submit"]:hover { background: #3b55c5; }
        .res { margin-top: 20px; padding: 15px; border-radius: 5px; }
        .ok { background: #e6ffe6; border-left: 4px solid #4caf50; }
        .erro { background: #ffe6e6; border-left: 4px solid #f44336; }
        .eq { color: #4caf50; }
        .iso { color: #ff9800; }
        .esc { color: #2196f3; }
    </style>
</head>
<body>
    <h1>Classificação de Triângulo</h1>
    <div class="box">
        <form method="POST">
            <label>Lado A:</label>
            <input type="number" name="a" step="0.1" min="0.1" required>
            <label>Lado B:</label>
            <input type="number" name="b" step="0.1" min="0.1" required>
            <label>Lado C:</label>
            <input type="number" name="c" step="0.1" min="0.1" required>
            <input type="submit" value="Classificar">
        </form>

        <?php
        if ($_POST) {
            $a = (float)$_POST['a'];
            $b = (float)$_POST['b'];
            $c = (float)$_POST['c'];

            echo "<div class='res'>";
            echo "<p>Lados: $a, $b, $c</p>";

            if ($a < $b + $c && $b < $a + $c && $c < $a + $b) {
                if ($a == $b && $b == $c) {
                    echo "<p class='ok eq'><b>Equilátero</b> - todos iguais</p>";
                } elseif ($a == $b || $a == $c || $b == $c) {
                    echo "<p class='ok iso'><b>Isósceles</b> - dois iguais</p>";
                } else {
                    echo "<p class='ok esc'><b>Escaleno</b> - todos diferentes</p>";
                }
            } else {
                echo "<p class='erro'><b>Não é triângulo!</b> A soma de dois lados deve ser maior que o terceiro.</p>";
            }
            echo "</div>";
        }
        ?>
    </div>
</body>
</html>
