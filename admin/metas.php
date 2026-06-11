<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';

$admin = require_admin();
$settings = get_settings();
$saved = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $goal = parse_money((string) ($_POST['meta_total'] ?? ''));
    $date = (string) ($_POST['data_casamento'] ?? '');
    $date = $date !== '' ? $date : null;

    if ($goal === null) {
        $error = 'Informe uma meta válida.';
    } else {
        $stmt = db()->prepare(
            'UPDATE configuracoes SET nome_projeto = :nome_projeto, nome_casal = :nome_casal, frase_principal = :frase_principal, texto_historia = :texto_historia, data_casamento = :data_casamento, meta_total = :meta_total, chave_pix = :chave_pix, whatsapp = :whatsapp, atualizado_em = NOW() WHERE id = :id'
        );
        $stmt->execute([
            'nome_projeto' => mb_substr(trim((string) $_POST['nome_projeto']), 0, 120),
            'nome_casal' => mb_substr(trim((string) $_POST['nome_casal']), 0, 160),
            'frase_principal' => mb_substr(trim((string) $_POST['frase_principal']), 0, 255),
            'texto_historia' => trim((string) $_POST['texto_historia']),
            'data_casamento' => $date,
            'meta_total' => $goal,
            'chave_pix' => mb_substr(trim((string) $_POST['chave_pix']), 0, 255),
            'whatsapp' => mb_substr(trim((string) $_POST['whatsapp']), 0, 60),
            'id' => $settings['id'],
        ]);

        $settings = get_settings();
        $saved = true;
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Metas - Vamos Casar!</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="admin-page">
    <?php include __DIR__ . '/partials_nav.php'; ?>
    <main class="admin-shell">
        <header class="admin-header">
            <div>
                <span class="section-kicker">Configurações</span>
                <h1>Metas e textos</h1>
            </div>
        </header>

        <?php if ($saved): ?><p class="alert alert--success">Configurações salvas com sucesso.</p><?php endif; ?>
        <?php if ($error): ?><p class="alert alert--error"><?= e($error) ?></p><?php endif; ?>

        <section class="admin-card">
            <form method="post" class="admin-form form-grid">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <label>
                    Nome do projeto
                    <input type="text" name="nome_projeto" value="<?= e($settings['nome_projeto']) ?>" required maxlength="120">
                </label>
                <label>
                    Nome do casal
                    <input type="text" name="nome_casal" value="<?= e($settings['nome_casal']) ?>" required maxlength="160">
                </label>
                <label class="span-2">
                    Frase principal
                    <input type="text" name="frase_principal" value="<?= e($settings['frase_principal']) ?>" required maxlength="255">
                </label>
                <label class="span-2">
                    Texto "Nossa escolha"
                    <textarea name="texto_historia" rows="6" required><?= e($settings['texto_historia']) ?></textarea>
                </label>
                <label>
                    Data do casamento
                    <input type="date" name="data_casamento" value="<?= e($settings['data_casamento'] ?? '') ?>">
                </label>
                <label>
                    Meta total
                    <input type="text" name="meta_total" value="<?= e(money_br($settings['meta_total'])) ?>" required>
                </label>
                <label>
                    Chave PIX
                    <input type="text" name="chave_pix" value="<?= e($settings['chave_pix']) ?>" required maxlength="255">
                </label>
                <label>
                    WhatsApp de contato
                    <input type="text" name="whatsapp" value="<?= e($settings['whatsapp']) ?>" maxlength="60">
                </label>
                <button class="button button--primary" type="submit">Salvar configurações</button>
            </form>
        </section>
    </main>
</body>
</html>
