<?php
$nome = "";
$categoria = "";
$preco = "";
$quantidade = "";
$erros = [];
$sucesso = false;

function seguro($valor) {
    return htmlspecialchars($valor, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    # 1) Receber e limpar
    $nome = trim($_POST["nome"] ?? "");
    $categoria = trim($_POST["categoria"] ?? "");
    $preco = trim($_POST["preco"] ?? "");
    $quantidade = trim($_POST["quantidade"] ?? "");

    # 2) Converter: aceita 250,00 | 1.250,00 | 250.00
    $precoTexto = $preco;
    if (strpos($precoTexto, ",") !== false) {
        $precoTexto = str_replace(",", ".", str_replace(".", "", $precoTexto));
    }
    $precoNum = is_numeric($precoTexto) ? round((float) $precoTexto, 2) : null;
    $qtdNum = filter_var($quantidade, FILTER_VALIDATE_INT);

    # 3) Validar (ifs separados para mostrar todos os erros)
    if ($nome === "" || mb_strlen($nome) > 100) {
        $erros[] = "Nome: obrigatório, com até 100 caracteres.";
    }
    if ($categoria === "" || mb_strlen($categoria) > 50) {
        $erros[] = "Categoria: obrigatória, com até 50 caracteres.";
    }
    if ($precoNum === null || $precoNum <= 0 || $precoNum > 99999999.99) {
        $erros[] = "Preço: informe um valor maior que zero.";
    }
    if ($qtdNum === false || $qtdNum < 0 || $qtdNum > 2147483647) {
        $erros[] = "Quantidade: informe um número inteiro, zero ou maior.";
    }

    # 4) Só acessa o banco se não houver erros
    if (empty($erros)) {
        try {
            # Ajuste usuário e senha conforme o seu MySQL
            $pdo = new PDO("mysql:host=localhost;dbname=loja;charset=utf8mb4", "root", "");
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $pdo->prepare(
                "INSERT INTO produtos (nome, categoria, preco, quantidade)
                 VALUES (:nome, :categoria, :preco, :quantidade)"
            );
            $stmt->bindValue(":nome", $nome);
            $stmt->bindValue(":categoria", $categoria);
            $stmt->bindValue(":preco", number_format($precoNum, 2, ".", ""));
            $stmt->bindValue(":quantidade", $qtdNum, PDO::PARAM_INT);
            $stmt->execute();

            $sucesso = true;
            # Limpa o formulário para o próximo cadastro
            $nome = $categoria = $preco = $quantidade = "";
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $erros[] = "Não foi possível gravar no banco de dados.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Produtos</title>
</head>
<body>

    <h1>Cadastro de Produtos</h1>

    <?php if ($sucesso): ?>
        <p style="color: green">Produto cadastrado com sucesso!</p>
    <?php endif; ?>

    <?php foreach ($erros as $erro): ?>
        <p style="color: red"><?= seguro($erro) ?></p>
    <?php endforeach; ?>

    <form method="POST">
        <label for="nome">Nome do produto:</label>
        <input type="text" id="nome" name="nome" value="<?= seguro($nome) ?>">
        <br><br>

        <label for="categoria">Categoria:</label>
        <input type="text" id="categoria" name="categoria" value="<?= seguro($categoria) ?>">
        <br><br>

        <label for="preco">Preço:</label>
        <input type="text" id="preco" name="preco" inputmode="decimal" value="<?= seguro($preco) ?>">
        <br><br>

        <label for="quantidade">Quantidade em estoque:</label>
        <input type="number" id="quantidade" name="quantidade" value="<?= seguro($quantidade) ?>">
        <br><br>

        <button type="submit">Cadastrar</button>
    </form>

</body>
</html>
