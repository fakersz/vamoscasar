<?php
declare(strict_types=1);

require_once __DIR__ . '/database.php';

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function money_br(float|int|string|null $value): string
{
    return 'R$ ' . number_format((float) $value, 2, ',', '.');
}

function parse_money(string $value): ?float
{
    $value = trim($value);

    if ($value === '') {
        return null;
    }

    $normalized = preg_replace('/[^\d,.-]/', '', $value);
    if ($normalized === null || $normalized === '') {
        return null;
    }

    if (str_contains($normalized, ',') && str_contains($normalized, '.')) {
        $normalized = str_replace('.', '', $normalized);
        $normalized = str_replace(',', '.', $normalized);
    } elseif (str_contains($normalized, ',')) {
        $normalized = str_replace(',', '.', $normalized);
    }

    if (!is_numeric($normalized)) {
        return null;
    }

    $amount = round((float) $normalized, 2);
    return $amount > 0 && $amount <= 1000000 ? $amount : null;
}

function get_settings(): array
{
    $stmt = db()->query('SELECT * FROM configuracoes ORDER BY id LIMIT 1');
    $settings = $stmt->fetch();

    if (!$settings) {
        return [
            'nome_projeto' => 'Vamos Casar!',
            'nome_casal' => 'Joao Silva & Maria Oliveira',
            'frase_principal' => 'Nosso maior presente é construir o futuro juntos.',
            'texto_historia' => 'Decidimos fazer uma celebração simples, com casamento no civil e um almoço em família. Em vez de presentes tradicionais, criamos essa caixinha para quem quiser nos ajudar a realizar nosso sonho de construir uma nova vida juntos.',
            'data_casamento' => null,
            'meta_total' => 30000,
            'chave_pix' => getenv('PIX_KEY') ?: 'pix@exemplo.com',
            'whatsapp' => '(11) 99999-9999',
        ];
    }

    return $settings;
}

function contribution_stats(): array
{
    $sql = "
        SELECT
            COALESCE(SUM(valor) FILTER (WHERE status = 'aprovado'), 0) AS total_aprovado,
            COALESCE(SUM(valor) FILTER (WHERE status = 'pendente'), 0) AS total_pendente,
            COALESCE(SUM(valor) FILTER (WHERE status = 'recusado'), 0) AS total_recusado,
            COUNT(*) AS total_contribuicoes,
            COUNT(*) FILTER (WHERE status = 'aprovado') AS qtd_aprovadas
        FROM contribuicoes
    ";

    return db()->query($sql)->fetch() ?: [
        'total_aprovado' => 0,
        'total_pendente' => 0,
        'total_recusado' => 0,
        'total_contribuicoes' => 0,
        'qtd_aprovadas' => 0,
    ];
}

function goal_percent(float $approved, float $goal): float
{
    if ($goal <= 0) {
        return 0.0;
    }

    return min(100.0, round(($approved / $goal) * 100, 1));
}

function csrf_token(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        exit('Requisicao invalida.');
    }
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function is_admin_host(): bool
{
    $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
    return str_starts_with($host, 'admin.');
}

function admin_url(string $path): string
{
    $path = '/' . ltrim($path, '/');

    if (is_admin_host()) {
        return $path;
    }

    return '/admin' . $path;
}

function admin_public_url(): string
{
    $adminUrl = rtrim((string) (getenv('ADMIN_URL') ?: ''), '/');
    if ($adminUrl !== '') {
        return $adminUrl . '/login.php';
    }

    $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
    $hostName = preg_replace('/:\d+$/', '', $host) ?: '';
    $isLocal = in_array($hostName, ['localhost', '127.0.0.1', '::1'], true);

    if ($host !== '' && !$isLocal && !str_starts_with($host, 'admin.')) {
        return '//admin.' . $host . '/login.php';
    }

    return '/admin/login.php';
}

function public_site_url(): string
{
    $appUrl = rtrim((string) (getenv('APP_URL') ?: ''), '/');
    if (is_admin_host()) {
        if ($appUrl !== '') {
            return $appUrl . '/';
        }

        $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
        if (str_starts_with($host, 'admin.')) {
            return '//' . substr($host, 6) . '/';
        }

        return '/';
    }

    return '/';
}

function wedding_date(?string $date): string
{
    if (!$date) {
        return 'Data em breve';
    }

    $timestamp = strtotime($date);
    return $timestamp ? date('d/m/Y', $timestamp) : 'Data em breve';
}
