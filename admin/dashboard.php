<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';

$admin = require_admin();
$settings = get_settings();
$stats = contribution_stats();
$approved = (float) $stats['total_aprovado'];
$goal = (float) $settings['meta_total'];
$percent = goal_percent($approved, $goal);

$stmt = db()->query('SELECT nome_convidado, valor, status, criado_em FROM contribuicoes ORDER BY criado_em DESC LIMIT 8');
$latest = $stmt->fetchAll();
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Vamos Casar!</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="admin-page">
    <?php include __DIR__ . '/partials_nav.php'; ?>
    <main class="admin-shell">
        <header class="admin-header">
            <div>
                <span class="section-kicker">Painel</span>
                <h1>Olá, <?= e($admin['nome']) ?></h1>
            </div>
            <p><?= e($settings['nome_casal']) ?> - <?= e((string) $percent) ?>% da meta</p>
        </header>

        <section class="metric-grid">
            <article><span>Total aprovado</span><strong><?= e(money_br($stats['total_aprovado'])) ?></strong></article>
            <article><span>Total pendente</span><strong><?= e(money_br($stats['total_pendente'])) ?></strong></article>
            <article><span>Total recusado</span><strong><?= e(money_br($stats['total_recusado'])) ?></strong></article>
            <article><span>Contribuições</span><strong><?= e((string) $stats['total_contribuicoes']) ?></strong></article>
        </section>

        <section class="admin-card">
            <div class="admin-card__header">
                <h2>Progresso da meta</h2>
                <strong><?= e((string) $percent) ?>%</strong>
            </div>
            <div class="progress"><span style="width: <?= e((string) $percent) ?>%"></span></div>
        </section>

        <section class="admin-card">
            <div class="admin-card__header">
                <h2>Últimas contribuições</h2>
                <a href="<?= e(admin_url('/contribuicoes.php')) ?>">Ver todas</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Nome</th><th>Valor</th><th>Status</th><th>Data</th></tr></thead>
                    <tbody>
                        <?php foreach ($latest as $row): ?>
                            <tr>
                                <td><?= e($row['nome_convidado']) ?></td>
                                <td><?= e(money_br($row['valor'])) ?></td>
                                <td><span class="status status--<?= e($row['status']) ?>"><?= e($row['status']) ?></span></td>
                                <td><?= e(date('d/m/Y H:i', strtotime($row['criado_em']))) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$latest): ?>
                            <tr><td colspan="4">Nenhuma contribuição registrada ainda.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
