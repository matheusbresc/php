<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sequência e Produto</title>
<style>
body{font-family:sans-serif;max-width:700px;margin:0 auto;padding:20px;background:#667eea;color:#333;min-height:100vh;}
h1{text-align:center;color:#fff;margin-bottom:20px;}
.box{background:#fff;padding:20px;border-radius:12px;}
label{display:block;margin-bottom:5px;font-weight:bold;}
input,button,select{width:100%;padding:10px;margin-bottom:15px;border:2px solid #ddd;border-radius:8px;font-size:15px;}
button{background:#667eea;color:#fff;border:none;cursor:pointer;}
button:hover{background:#5a67d8;}
.result{background:#e8f5e8;padding:15px;border-radius:8px;margin-top:20px;border-left:4px solid #4caf50;}
.sequence{display:flex;flex-wrap:wrap;gap:8px;justify-content:center;margin:15px 0;}
.num{background:#667eea;color:#fff;padding:6px 10px;border-radius:20px;font-weight:bold;}
.product{font-weight:bold;text-align:center;margin-top:15px;}
a{display:inline-block;margin-top:15px;text-decoration:none;color:#667eea;font-weight:bold;}
</style>
</head>
<body>
<h1>Sequência e Produto</h1>
<div class="box">
<form method="post">
<label for="n">Número:</label>
<input type="number" id="n" name="n" min="1" max="100" required>
<button type="submit">Calcular</button>
</form>

<?php
if($_POST){
    $n=(int)$_POST['n'];
    $p=1;
    echo "<div class='result'>";
    echo "<div class='sequence'>";
    for($i=1;$i<=$n;$i++){
        echo "<div class='num'>$i</div>";
        $p*=$i;
    }
    echo "</div>";
    echo "<div class='product'>Produto (Fatorial): $p</div>";

    echo "<p><strong>Cálculo:</strong> ";
    for($i=1;$i<=$n;$i++){
        echo $i;
        if($i<$n) echo " × ";
    }
    echo " = $p</p>";
    echo "</div>";
}
?>

<a href="funcoes.php">← Voltar</a>
</div>
</body>
</html>
