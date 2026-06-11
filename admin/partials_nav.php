<?php
$navAdmin = $admin ?? current_admin();
?>
<aside class="admin-nav">
    <a class="brand" href="<?= e(admin_url('/dashboard.php')) ?>">Vamos Casar!</a>
    <nav>
        <a href="<?= e(admin_url('/dashboard.php')) ?>">Dashboard</a>
        <a href="<?= e(admin_url('/contribuicoes.php')) ?>">Contribuições</a>
        <a href="<?= e(admin_url('/metas.php')) ?>">Metas</a>
        <a href="<?= e(public_site_url()) ?>" target="_blank" rel="noopener">Ver site</a>
    </nav>
    <form method="post" action="<?= e(admin_url('/logout.php')) ?>">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <button type="submit">Sair<?= $navAdmin ? ' de ' . e($navAdmin['nome']) : '' ?></button>
    </form>
</aside>
