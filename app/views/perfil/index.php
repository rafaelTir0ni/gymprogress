<?php $pageTitle = 'Meu perfil'; require __DIR__ . '/_top.php'; ?>
<div class="perfil-heading"><h1>Perfil</h1></div>
<?php if ($notice !== ''): ?><p class="perfil-alert" role="status"><?= e($notice) ?></p><?php endif; ?>
<section class="perfil-card perfil-person"><?= profileAvatarMarkup($account['foto_perfil'] ?? null, (string) $account['nome'], 'perfil-avatar') ?><div><h2><?= e($account['nome']) ?></h2><p><?= e($account['email']) ?></p><a class="perfil-edit-link" href="<?= e(routeUrl('perfil-editar')) ?>">Editar perfil</a></div></section>
<section class="perfil-card perfil-menu" aria-label="Opções do perfil">
<a href="<?= e(routeUrl('historico')) ?>">Histórico de treinos <span aria-hidden="true">›</span></a>
<a href="<?= e(routeUrl('metas')) ?>">Metas e conquistas <span aria-hidden="true">›</span></a>
<a href="<?= e(routeUrl('perfil-seguranca')) ?>">Alterar senha <span aria-hidden="true">›</span></a>
<a href="<?= e(routeUrl('perfil-configuracoes')) ?>">Configurações do aplicativo <span aria-hidden="true">›</span></a>
</section>
<form action="<?= e(routeUrl('logout')) ?>" method="post" class="perfil-logout"><input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>"><button type="submit">Sair da conta</button></form>
<?php require __DIR__ . '/_bottom.php'; ?>
