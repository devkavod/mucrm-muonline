<?php
/* ProfileGuild.vue — perfil público da guild. Variáveis do handler: $profile. */
require_once base_path('themes/muvoke/_helpers.php');

$image   = theme_src('images/banner.jpg');
$members = muvoke_rows($profile->members ?? []);

$facts = [
    ['Score', $profile->G_Score ?? 0],
    ['Membros', $profile->TotalMembers ?? 0],
    ['Total de resets', $profile->TotalResets ?? 0],
];

$role = static function (mixed $status): string {
    $value = (int) ($status ?: 0);

    return $value >= 128 ? 'master' : ($value >= 64 ? 'assistant' : 'member');
};
?>
<section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-panel">
    <div class="absolute inset-0 bg-cover bg-center opacity-30" style="background-image: url('<?= e($image) ?>')"></div>
    <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(11,10,9,0.97)_0%,rgba(11,10,9,0.8)_60%,rgba(11,10,9,0.5)_100%)]"></div>

    <div class="relative flex flex-col items-center gap-8 p-6 sm:p-10 md:flex-row">
        <div class="flex h-36 w-36 shrink-0 items-center justify-center rounded-3xl border-2 border-blue-500/50 bg-black/50 p-3 shadow-[0_0_40px_-10px_rgba(255,120,28,0.6)]">
            <?= muvoke_mark($profile->G_Mark ?? null, 'h-full w-full overflow-hidden rounded-xl', 128) ?>
        </div>
        <div class="min-w-0 flex-1 text-center md:text-left">
            <p class="eyebrow">Guild</p>
            <h1 class="display mt-2 break-words text-4xl sm:text-5xl"><?= e($profile->G_Name ?? '') ?></h1>
            <p class="mt-3 text-sm text-zinc-400">
                Guild Master
                <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $profile->G_Master ?? ''])) ?>" class="font-display font-extrabold text-white hover:text-blue-300"><?= e($profile->G_Master ?? '') ?></a>
            </p>
        </div>
        <dl class="grid w-full grid-cols-3 gap-2 md:w-auto">
            <?php foreach ($facts as [$label, $fact]): ?>
                <div class="rounded-2xl border border-white/10 bg-black/55 px-4 py-3 text-center backdrop-blur-sm">
                    <dt class="text-[11px] text-zinc-400"><?= e($label) ?></dt>
                    <dd class="mt-0.5 font-display text-xl font-extrabold text-white"><?= e(muvoke_money($fact)) ?></dd>
                </div>
            <?php endforeach; ?>
        </dl>
    </div>
</section>

<section class="card overflow-hidden">
    <div class="card-head">
        <h2 class="card-title">Membros</h2>
        <span class="chip"><?= e(count($members)) ?></span>
    </div>
    <?php if ($members): ?>
        <div class="overflow-x-auto">
            <table class="table min-w-[520px]">
                <thead>
                    <tr>
                        <th>Personagem</th>
                        <th class="text-center">Cargo</th>
                        <th class="text-center">Level</th>
                        <th class="text-right">Resets</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($members as $member): ?>
                        <tr>
                            <td>
                                <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $member->Name])) ?>" class="font-semibold text-white hover:text-blue-300"><?= e($member->Name) ?></a>
                                <span class="block text-xs text-zinc-500"><?= e(muvoke_class_name($member->Class)) ?></span>
                            </td>
                            <td class="text-center">
                                <?php $kind = $role($member->G_Status); ?>
                                <?php if ($kind === 'master'): ?>
                                    <span class="chip-gold">Guild Master</span>
                                <?php elseif ($kind === 'assistant'): ?>
                                    <span class="chip">Assistente</span>
                                <?php else: ?>
                                    <span class="text-xs text-zinc-500">Membro</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center font-display font-bold text-zinc-200"><?= e($member->cLevel) ?></td>
                            <td class="text-right font-display font-extrabold text-white"><?= e(muvoke_money($member->Resets)) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="p-5"><p class="empty">Esta guild ainda não tem membros listados.</p></div>
    <?php endif; ?>
</section>
