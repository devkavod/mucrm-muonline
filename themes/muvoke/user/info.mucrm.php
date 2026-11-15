<?php
/* Account/Panel.vue — painel da conta: saldos, remoção de VIP e personagens. */
require_once base_path('themes/muvoke/_helpers.php');

$user   = account();
$shell  = muvoke_account();
$name   = $shell['name'] ?? '';
$wallet = $shell['coins'] ?? [];

try {
    $characters = muvoke_rows($user->characters ?? []);
} catch (\Throwable) {
    $characters = [];
}

$hasVip = (int) ($user->{config('app.vip.column')} ?? 0) !== 0;
?>
<?= view('_components.web.page-start', [
    'title'       => $name !== '' ? 'Olá, ' . $name : 'Minha conta',
    'description' => 'Seus saldos e personagens. Use o menu ao lado para gerenciar a conta.',
]) ?>
    <?php if ($wallet): ?>
        <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
            <?php foreach ($wallet as $coin): ?>
                <div class="rounded-2xl border border-zinc-800 bg-black/30 px-4 py-4">
                    <p class="truncate text-xs text-zinc-500"><?= e($coin['name']) ?></p>
                    <p class="mt-1 truncate font-display text-2xl font-extrabold text-white"><?= e($coin['value']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="text-sm text-zinc-500">Nenhuma moeda configurada.</p>
    <?php endif; ?>

    <?php if ($hasVip): ?>
        <form action="<?= e(to('user.vip.remove')) ?>" method="POST"
            class="flex flex-col gap-4 rounded-2xl border border-blood-800/60 bg-blood-950/30 p-4 sm:flex-row sm:items-end sm:justify-between">
            <?= csrf() ?>
            <?= method('PATCH') ?>

            <div class="flex items-start gap-3">
                <input type="checkbox" id="confirm_vip_remove" name="confirm_vip_remove" class="mt-1 size-4 cursor-pointer rounded border-zinc-700 bg-black/40 accent-red-500" />
                <label for="confirm_vip_remove" class="cursor-pointer select-none text-sm">
                    <span class="font-semibold text-zinc-200">Estou ciente e desejo remover meu VIP atual</span>
                    <span class="mt-0.5 block text-xs text-blood-300">Sua conta retornará ao <strong>plano gratuito</strong>.</span>
                    <?php if (($vipError = error('confirm_vip_remove')) !== ''): ?>
                        <span class="mt-1 block text-xs text-blood-300"><?= e($vipError) ?></span>
                    <?php endif; ?>
                </label>
            </div>

            <button type="submit" class="btn-danger btn-sm shrink-0">
                <i data-lucide="trash-2" class="h-4 w-4"></i>
                Remover VIP atual
            </button>
        </form>
    <?php endif; ?>
<?= view('_components.web.page-end') ?>

<section class="card overflow-hidden">
    <div class="card-head">
        <h2 class="card-title">Meus personagens</h2>
        <span class="chip"><?= e(count($characters)) ?></span>
    </div>

    <?php if ($characters): ?>
        <div class="grid gap-4 p-5 sm:grid-cols-2 xl:grid-cols-3">
            <?php foreach ($characters as $character): ?>
                <a href="<?= e(to('user.character.profile', ['name' => $character->Name])) ?>"
                    class="group flex items-center gap-4 rounded-2xl border border-zinc-800 bg-black/25 p-4 transition-all hover:-translate-y-0.5 hover:border-blue-500/50">
                    <img src="<?= e(avatar($character->Avatar)) ?>" alt="" class="h-16 w-16 shrink-0 rounded-xl border border-zinc-800 object-cover" />
                    <span class="min-w-0 flex-1">
                        <span class="block truncate font-display text-base font-extrabold text-white group-hover:text-blue-300"><?= e($character->Name) ?></span>
                        <span class="block truncate text-xs text-zinc-500"><?= e(muvoke_class_name($character->Class)) ?></span>
                        <span class="mt-2 inline-block font-display text-[11px] font-bold uppercase text-blue-400">Gerenciar ›</span>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="p-5">
            <p class="empty">Você ainda não possui personagens nesta conta.</p>
        </div>
    <?php endif; ?>
</section>
