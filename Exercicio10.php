<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Exercício 10 - Soma e Contagem</title>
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
.numbers-grid {
    display: grid;
    grid-template-columns: repeat(10, 1fr);
    gap: 5px;
    margin: 20px 0;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}
.number-cell {
    padding: 8px;
    text-align: center;
    border-radius: 5px;
    font-weight: bold;
}
.positive { background: #4caf50; color: white; }
.negative { background: #f44336; color: white; }
.zero { background: #9e9e9e; color: white; }
.summary {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-top: 20px;
}
.summary-item {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
}
.summary-value {
    font-size: 2em;
    font-weight: bold;
    color: #667eea;
}
.form-group { margin-bottom: 20px; }
.form-group label { display: block; margin-bottom: 8px; font-weight: bold; color: #333; }
.form-group textarea {
    width: 100%;
    padding: 12px;
    border: 2px solid #ddd;
    border-radius: 8px;
    font-size: 14px;
    resize: vertical;
    min-height: 80px;
    box-sizing: border-box;
}
.form-group textarea:focus {
    border-color: #667eea;
    outline: none;
}
</style>
</head>
<body>
<h1>Exercício 10: Soma e Contagem</h1>
<div class="container">
<p><strong>Objetivo:</strong> Entrar com 20 números e imprimir a soma dos positivos e o total de números negativos.</p>

<form method="POST">
    <div class="form-group">
        <label for="numeros">Digite 20 números separados por vírgula:</label>
        <textarea id="numeros" name="numeros" maxlength="200" placeholder="Exemplo: 15, -8, 23, -12, 7, 0, -5, 18, -3, 25, 11, -9, 4, -16, 22, -1, 13, -20, 6, 14" required></textarea>
    </div>
    <input type="submit" value="Calcular Soma e Contagem">
</form>

<?php
if ($_POST && isset($_POST['numeros'])) {
    $numeros = array_map('intval', array_map('trim', explode(',', $_POST['numeros'])));
    if(count($numeros) !== 20) {
        echo "<div class='result' style='background:#ffe8e8;border-left:4px solid #f44336;'>
                <h3>Erro:</h3>
                <p>Digite exatamente 20 números separados por vírgula. Você digitou ".count($numeros)." números.</p>
              </div>";
    } else {
        $soma_positivos = $total_negativos = $total_zeros = 0;
        echo "<div class='result'><h3>20 números:</h3><div class='numbers-grid'>";
        foreach($numeros as $num) {
            $class = $num>0?'positive':($num<0?'negative':'zero');
            echo "<div class='number-cell $class'>$num</div>";
            if($num>0)$soma_positivos+=$num;
            elseif($num<0)$total_negativos++;
            else $total_zeros++;
        }
        echo "</div>";
        echo "<div class='summary'>
                <div class='summary-item'><h4>Soma dos Positivos</h4><div class='summary-value'>$soma_positivos</div></div>
                <div class='summary-item'><h4>Total de Negativos</h4><div class='summary-value'>$total_negativos</div></div>
              </div>";
        if($total_zeros>0) echo "<p><strong>Observação:</strong> $total_zeros zero(s) não são contados na soma nem na contagem.</p>";
        echo "</div>";
    }
}
?>

<a href="funcoes.php" class="back-link">← Voltar para a lista</a>
</div>
</body>
</html>
