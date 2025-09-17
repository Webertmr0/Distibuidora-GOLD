<?php
$produtos = [
    1 => ["Nome" => "Stela", "ML" => "600", "Subtotal" => 10.90],
    2 => ["Nome" => "Beats", "ML" => "269", "Subtotal" => 8.90],
    3 => ["Nome" => "Água", "ML" => "350", "Subtotal" => 5.00]
];
$id = $_GET['id'] ?? 1;
$produto = $produtos[$id];
?>


<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Distribuidora GOLD</title>
    <link rel="stylesheet" href="style.css">

</head>

<body>

    <header>
        <h1>Distribuidora GOLD</h1>
    </header>

    <nav>
        <a href="#inicio">Início</a>
        <a href="#categorias">Categorias</a>
        <a href="#produtos">Produtos</a>
        <a href="#sobre">Sobre</a>
        <a href="#contato">Contato</a>
    </nav>

    <section id="inicio">
        <h2>Bem-vindo</h2>
        <p>Distribuidora de bebidas com qualidade e preço justo.</p>
    </section>

    <section id="categorias">
        <h2>Categorias</h2>
        <div class="grid">
            <div class="card">Cervejas</div>
            <div class="card">Destilados</div>
            <div class="card">Sem Álcool</div>
            <div class="card">Conveniência</div>
        </div>
    </section>

    <section id="produtos">
        <h2>Produtos</h2>
        <div class="grid">
    <?php foreach ($produtos as $id => $produto): ?>
      <article class="card produto">
        <h3 class="produto-nome"><?= ($produto['Nome']) ?></h3>
        <p class="produto-ml"><?= (int)$produto['ML'] ?> ml</p>

        <div class="produto-footer">
          <span class="preco">R$ <?= number_format((float)($produto['Subtotal'] ?? 0), 2, ',', '.') ?></span>
          <a class="btn" href="produto.php?id=<?= $id ?>">Ver detalhes</a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

    <section id="sobre">
        <h2>Sobre</h2>
        <p>Informações sobre a Distribuidora GOLD.</p>
    </section>

    <section id="contato">
        <h2>Contato</h2>
        <p>Endereço, telefone e formas de contato aqui.</p>
    </section>

    <footer>
        © 2025 Distribuidora GOLD. Todos os direitos reservados.
    </footer>
</body>

</html>
