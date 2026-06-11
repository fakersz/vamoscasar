<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';

if (current_admin()) {
    redirect(admin_url('/dashboard.php'));
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $email = (string) ($_POST['email'] ?? '');
    $password = (string) ($_POST['senha'] ?? '');

    if (login_admin($email, $password)) {
        redirect(admin_url('/dashboard.php'));
    }

    $error = 'E-mail ou senha inválidos.';
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Vamos Casar!</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="admin-login">
    <main class="login-card">
        <a class="brand" href="/">Vamos Casar!</a>
        <h1>Acesso administrativo</h1>
        <?php if ($error): ?>
            <p class="alert alert--error"><?= e($error) ?></p>
        <?php endif; ?>
        <form method="post" class="admin-form">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <label>
                E-mail
                <input type="email" name="email" required autocomplete="email">
            </label>
            <label>
                Senha
                <input type="password" name="senha" required autocomplete="current-password">
            </label>
            <button class="button button--primary button--full" type="submit">Entrar</button>
        </form>
    </main>
</body>
</html>
