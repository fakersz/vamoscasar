<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/helpers.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'contribute') {
    verify_csrf();

    $name = trim((string) ($_POST['nome_convidado'] ?? ''));
    $message = trim((string) ($_POST['mensagem'] ?? ''));
    $amount = parse_money((string) ($_POST['valor'] ?? ''));

    if ($name !== '' && $amount !== null) {
        $stmt = db()->prepare(
            'INSERT INTO contribuicoes (nome_convidado, valor, mensagem, status) VALUES (:nome, :valor, :mensagem, :status)'
        );
        $stmt->execute([
            'nome' => mb_substr($name, 0, 120),
            'valor' => $amount,
            'mensagem' => $message !== '' ? mb_substr($message, 0, 1000) : null,
            'status' => 'pendente',
        ]);

        redirect('/obrigado.php');
    }
}

$settings = get_settings();
$stats = contribution_stats();
$approved = (float) $stats['total_aprovado'];
$goal = (float) $settings['meta_total'];
$percent = goal_percent($approved, $goal);

$cards = [
    ['icon' => '☕', 'title' => 'Um café para a viagem', 'value' => 20],
    ['icon' => '🍕', 'title' => 'Um jantar para o casal', 'value' => 50],
    ['icon' => '🚕', 'title' => 'Transporte', 'value' => 100],
    ['icon' => '🧳', 'title' => 'Ajuda com mala', 'value' => 250],
    ['icon' => '✈️', 'title' => 'Ajuda com passagem', 'value' => 500],
    ['icon' => '❤️', 'title' => 'Contribuição livre', 'value' => ''],
];

$messagesStmt = db()->prepare(
    "SELECT nome_convidado, mensagem, criado_em FROM contribuicoes WHERE status = 'aprovado' AND mensagem IS NOT NULL AND mensagem <> '' ORDER BY criado_em DESC LIMIT 12"
);
$messagesStmt->execute();
$messages = $messagesStmt->fetchAll();
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($settings['nome_projeto']) ?> - <?= e($settings['nome_casal']) ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <header class="hero">
        <img src="/assets/img/banner.jpg" alt="Detalhes delicados de casamento" class="hero__image">
        <nav class="topbar">
            <a class="brand" href="/"><?= e($settings['nome_projeto']) ?></a>
            <a class="admin-link" href="<?= e(admin_public_url()) ?>">Admin</a>
        </nav>
        <div class="hero__content">
            <p class="eyebrow">Casamento civil - <?= e(wedding_date($settings['data_casamento'] ?? null)) ?></p>
            <h1><?= e($settings['nome_casal']) ?></h1>
            <p><?= e($settings['frase_principal']) ?></p>
            <button class="button button--primary" data-open-modal data-value="20">Contribuir com PIX</button>
        </div>
    </header>

    <main>
        <section class="section intro">
            <div>
                <span class="section-kicker">Nossa escolha</span>
                <h2>Uma celebração simples, cheia de significado.</h2>
            </div>
            <p><?= nl2br(e($settings['texto_historia'])) ?></p>
        </section>

        <section class="section goal-panel" aria-label="Meta de contribuicoes">
            <div class="goal-panel__header">
                <div>
                    <span class="section-kicker">Meta</span>
                    <h2><?= e(money_br($goal)) ?></h2>
                </div>
                <strong><?= e((string) $percent) ?>%</strong>
            </div>
            <div class="progress" aria-label="Progresso da meta">
                <span style="width: <?= e((string) $percent) ?>%"></span>
            </div>
            <div class="goal-grid">
                <div>
                    <span>Total arrecadado</span>
                    <strong><?= e(money_br($approved)) ?></strong>
                </div>
                <div>
                    <span>Contribuições aprovadas</span>
                    <strong><?= e((string) $stats['qtd_aprovadas']) ?></strong>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="section-heading">
                <span class="section-kicker">Caixinha PIX</span>
                <h2>Escolha uma forma de participar</h2>
            </div>
            <div class="catalog">
                <?php foreach ($cards as $card): ?>
                    <button class="gift-card" data-open-modal data-value="<?= e((string) $card['value']) ?>">
                        <span><?= e($card['icon']) ?></span>
                        <strong><?= e($card['title']) ?></strong>
                        <small><?= $card['value'] === '' ? 'Valor livre' : e(money_br($card['value'])) ?></small>
                    </button>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="section messages">
            <div class="section-heading">
                <span class="section-kicker">Mensagens de carinho</span>
                <h2>Palavras que ficam guardadas</h2>
            </div>
            <?php if ($messages): ?>
                <div class="message-grid">
                    <?php foreach ($messages as $message): ?>
                        <article class="message-card">
                            <p><?= nl2br(e($message['mensagem'])) ?></p>
                            <strong><?= e($message['nome_convidado']) ?></strong>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="empty">As primeiras mensagens aprovadas aparecerão aqui em breve.</p>
            <?php endif; ?>
        </section>
    </main>

    <footer class="footer">
        <p><?= e($settings['nome_projeto']) ?> - feito para celebrar o começo de uma nova vida.</p>
    </footer>

    <div class="modal" id="contributionModal" aria-hidden="true">
        <div class="modal__overlay" data-close-modal></div>
        <section class="modal__box" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
            <button class="modal__close" type="button" data-close-modal aria-label="Fechar">×</button>
            <span class="section-kicker">Contribuição por PIX</span>
            <h2 id="modalTitle"><?= e($settings['nome_casal']) ?> agradecem</h2>
            <form method="post" class="contribution-form">
                <input type="hidden" name="action" value="contribute">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <label>
                    Valor escolhido
                    <input type="text" name="valor" id="valor" inputmode="decimal" required>
                </label>
                <label>
                    Nome do convidado
                    <input type="text" name="nome_convidado" maxlength="120" required>
                </label>
                <label>
                    Mensagem opcional
                    <textarea name="mensagem" rows="4" maxlength="1000"></textarea>
                </label>
                <div class="pix-box">
                    <img src="/assets/img/qrcode-pix.svg" alt="QR Code PIX">
                    <div>
                        <span>Chave PIX</span>
                        <strong id="pixKey"><?= e($settings['chave_pix']) ?></strong>
                        <button class="button button--ghost" type="button" data-copy-pix>Copiar chave PIX</button>
                        <small id="copyFeedback" aria-live="polite"></small>
                    </div>
                </div>
                <button class="button button--primary button--full" type="submit">Já fiz o PIX</button>
            </form>
        </section>
    </div>

    <script src="/assets/js/main.js"></script>
</body>
</html>
