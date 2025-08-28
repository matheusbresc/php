<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Ordenação Decrescente</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #667eea;
      color: #333;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }
    .box {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      width: 300px;
      text-align: center;
    }
    input[type="number"], button {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
    button {
      background: #667eea;
      color: #fff;
      cursor: pointer;
      border: none;
    }
    button:hover {
      background: #5a67d8;
    }
    .nums {
      display: flex;
      justify-content: center;
      gap: 10px;
      margin-top: 10px;
    }
    .num {
      background: #667eea;
      color: #fff;
      padding: 8px 12px;
      border-radius: 6px;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="box">
    <h2>Ordenar Decrescente</h2>
    <form method="POST">
      <input type="number" name="n1" placeholder="Primeiro número" required>
      <input type="number" name="n2" placeholder="Segundo número" required>
      <input type="number" name="n3" placeholder="Terceiro número" required>
      <button type="submit">Ordenar</button>
    </form>

    <?php
    if ($_POST) {
      $nums = [(float)$_POST['n1'], (float)$_POST['n2'], (float)$_POST['n3']];
      rsort($nums);

      echo "<div class='nums'>";
      foreach ($nums as $n) {
        echo "<div class='num'>$n</div>";
      }
      echo "</div>";
    }
    ?>
  </div>
</body>
</html>
