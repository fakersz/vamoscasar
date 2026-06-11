<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/helpers.php';
$settings = get_settings();
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Obrigado - <?= e($settings['nome_projeto']) ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="thanks-page">
    <main class="thanks">
        <a class="brand" href="/"><?= e($settings['nome_projeto']) ?></a>
        <section class="thanks-card">
            <span class="section-kicker">PIX recebido para conferência</span>
            <h1>Obrigado por fazer parte desse sonho.</h1>
            <p>Sua contribuição será confirmada em breve.</p>
            <a class="button button--primary" href="/">Voltar para a página inicial</a>
        </section>
    </main>
</body>
</html>
