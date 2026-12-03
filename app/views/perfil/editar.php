<?php $pageTitle = 'Editar perfil'; require __DIR__ . '/_top.php'; ?>
<a class="perfil-back" href="<?= e(routeUrl('perfil')) ?>">← Voltar ao perfil</a><h1>Editar perfil</h1>
<?php if ($notice !== ''): ?><p class="perfil-alert" role="status"><?= e($notice) ?></p><?php endif; ?>
<section class="perfil-card" aria-labelledby="perfil-foto-titulo">
<h2 id="perfil-foto-titulo">Foto de perfil</h2>
<?= profileAvatarMarkup($account['foto_perfil'] ?? null, (string) $account['nome'], 'perfil-avatar') ?>
<p class="perfil-muted">Selecione uma foto JPEG, PNG ou WebP da galeria.</p>
<form method="post" action="<?= e(routeUrl('perfil-foto-salvar')) ?>" enctype="multipart/form-data" class="perfil-photo-form" id="gp-photo-form">
<input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>">
<label for="foto"><?= profileImageName($account['foto_perfil'] ?? null) ? 'Alterar foto' : 'Adicionar foto' ?></label><input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" required>
<p class="perfil-muted gp-photo-hint">Escolha uma imagem e ajuste o zoom e a posição antes de salvar.</p>
<button type="submit" id="gp-photo-fallback">Salvar foto</button>
</form>
<dialog id="gp-crop-dialog" class="gp-crop-dialog" aria-labelledby="gp-crop-title">
  <div class="gp-crop-content">
    <h2 id="gp-crop-title">Ajustar foto</h2>
    <p>Arraste para posicionar. Use o controle para aproximar ou afastar.</p>
    <div class="gp-crop-preview"><canvas id="gp-crop-canvas" width="512" height="512" aria-label="Prévia da foto quadrada"></canvas></div>
    <label for="gp-crop-zoom">Zoom</label>
    <input id="gp-crop-zoom" type="range" min="1" max="3" step="0.01" value="1">
    <p class="gp-crop-error" id="gp-crop-error" role="alert" hidden></p>
    <div class="gp-crop-actions"><button type="button" id="gp-crop-cancel">Cancelar</button><button type="button" id="gp-crop-save">Aplicar e salvar</button></div>
  </div>
</dialog>
<script src="assets/js/perfil-foto.js" defer></script>
<?php if (profileImageName($account['foto_perfil'] ?? null)): ?>
<form method="post" action="<?= e(routeUrl('perfil-foto-remover')) ?>" class="perfil-remove-photo">
<input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>"><button type="submit">Remover foto</button>
</form>
<?php endif; ?>
</section>
<?php if ($error !== ''): ?><p class="perfil-error" role="alert"><?= e($error) ?></p><?php endif; ?>
<form method="post" class="perfil-card perfil-form" action="<?= e(routeUrl('perfil-editar')) ?>">
<input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>">
<label>Nome<input name="nome" required maxlength="120" autocomplete="name" value="<?= e($values['nome']) ?>"></label>
<label>E-mail<input type="email" name="email" required maxlength="190" autocomplete="email" value="<?= e($values['email']) ?>"></label>
<button type="submit">Salvar alterações</button>
</form>
<?php require __DIR__ . '/_bottom.php'; ?>
