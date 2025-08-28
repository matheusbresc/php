<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca</title>
    <style>
        body {
            font-family: sans-serif;
            max-width: 700px;
            margin: 0 auto;
            padding: 20px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
            color: #333;
        }
        h1 {
            color: #fff;
            text-align: center;
            margin-bottom: 20px;
        }
        .box {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,.1);
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
        }
        button {
            background: #667eea;
            color: #fff;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover { background: #5a67d8; }
        .recibo {
            margin-top: 20px;
            border: 2px solid #667eea;
            border-radius: 10px;
            padding: 20px;
            font-family: monospace;
            background: #f9f9f9;
        }
        .recibo h2 {
            text-align: center;
            margin-bottom: 15px;
            color: #667eea;
        }
        .item { margin: 6px 0; }
        .item span { font-weight: bold; }
        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #667eea;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h1>Sistema de Biblioteca</h1>
    <div class="box">
        <form method="post">
            <label for="livro">Livro</label>
            <input type="text" id="livro" name="livro" required>
            
            <label for="usuario">Usuário</label>
            <select id="usuario" name="usuario" required>
                <option value="">Selecione...</option>
                <option value="professor">Professor</option>
                <option value="aluno">Aluno</option>
            </select>

            <button type="submit">Gerar Recibo</button>
        </form>

        <?php if ($_POST): 
            $livro = htmlspecialchars($_POST['livro']);
            $usuario = $_POST['usuario'];
            $dias = $usuario == "professor" ? 10 : 3;
            $hoje = date('d/m/Y');
            $devolucao = date('d/m/Y', strtotime("+$dias days"));
        ?>
        <div class="recibo">
            <h2>RECIBO</h2>
            <div class="item"><span>Livro:</span> <?= $livro ?></div>
            <div class="item"><span>Usuário:</span> <?= ucfirst($usuario) ?></div>
            <div class="item"><span>Empréstimo:</span> <?= $hoje ?></div>
            <div class="item"><span>Prazo:</span> <?= $dias ?> dias</div>
            <div class="item"><span>Devolução:</span> <?= $devolucao ?></div>
        </div>
        <?php endif; ?>

        <a href="funcoes.php">← Voltar</a>
    </div>
</body>
</html>
