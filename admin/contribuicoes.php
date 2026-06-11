<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';

$admin = require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $action = (string) ($_POST['action'] ?? '');

    if ($id) {
        if (in_array($action, ['aprovado', 'recusado', 'pendente'], true)) {
            $stmt = db()->prepare('UPDATE contribuicoes SET status = :status, atualizado_em = NOW() WHERE id = :id');
            $stmt->execute(['status' => $action, 'id' => $id]);
        } elseif ($action === 'excluir') {
            $stmt = db()->prepare('DELETE FROM contribuicoes WHERE id = :id');
            $stmt->execute(['id' => $id]);
        }
    }

    redirect(admin_url('/contribuicoes.php'));
}

$stmt = db()->query('SELECT * FROM contribuicoes ORDER BY criado_em DESC');
$rows = $stmt->fetchAll();
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contribuições - Vamos Casar!</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="admin-page">
    <?php include __DIR__ . '/partials_nav.php'; ?>
    <main class="admin-shell">
        <header class="admin-header">
            <div>
                <span class="section-kicker">Administração</span>
                <h1>Contribuições</h1>
            </div>
        </header>

        <section class="admin-card">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Valor</th>
                            <th>Mensagem</th>
                            <th>Status</th>
                            <th>Data</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $row): ?>
                            <tr>
                                <td><?= e($row['nome_convidado']) ?></td>
                                <td><?= e(money_br($row['valor'])) ?></td>
                                <td class="message-cell"><?= e($row['mensagem'] ?? '') ?></td>
                                <td><span class="status status--<?= e($row['status']) ?>"><?= e($row['status']) ?></span></td>
                                <td><?= e(date('d/m/Y H:i', strtotime($row['criado_em']))) ?></td>
                                <td>
                                    <div class="action-row">
                                        <?php foreach (['aprovado' => 'Aprovar', 'recusado' => 'Recusar'] as $status => $label): ?>
                                            <form method="post">
                                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                                <input type="hidden" name="id" value="<?= e((string) $row['id']) ?>">
                                                <input type="hidden" name="action" value="<?= e($status) ?>">
                                                <button type="submit"><?= e($label) ?></button>
                                            </form>
                                        <?php endforeach; ?>
                                        <form method="post" onsubmit="return confirm('Excluir esta contribuição?');">
                                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                            <input type="hidden" name="id" value="<?= e((string) $row['id']) ?>">
                                            <input type="hidden" name="action" value="excluir">
                                            <button class="danger" type="submit">Excluir</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$rows): ?>
                            <tr><td colspan="6">Nenhuma contribuição registrada ainda.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
